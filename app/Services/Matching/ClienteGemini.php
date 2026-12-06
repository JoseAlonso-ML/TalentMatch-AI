<?php

namespace App\Services\Matching;

use Exception;
use Illuminate\Support\Facades\Http;

// Cliente HTTP para la API REST de Google Gemini.
// La clave se envia en la cabecera x-goog-api-key (no en la URL) para que no aparezca en logs.
class ClienteGemini
{
    private function config($clave)
    {
        return config('services.gemini.' . $clave);
    }

    public function estaConfigurado()
    {
        return !empty($this->config('api_key'));
    }

    private function post($ruta, array $cuerpo)
    {
        if (!$this->estaConfigurado()) {
            throw new Exception('Falta GEMINI_API_KEY en el archivo .env.');
        }

        $url = $this->config('url') . '/' . $ruta;
        $intentos = 6;
        $respuesta = null;

        for ($intento = 1; $intento <= $intentos; $intento++) {
            $respuesta = Http::withHeaders(['x-goog-api-key' => $this->config('api_key')])
                ->timeout((int) $this->config('timeout'))
                ->acceptJson()
                ->post($url, $cuerpo);

            if (!$respuesta->failed()) {
                return $respuesta->json();
            }

            $reintentable = in_array($respuesta->status(), [429, 500, 502, 503, 504], true);
            if (!$reintentable || $intento === $intentos) {
                break;
            }

            sleep($this->esperaReintento($respuesta, $intento));
        }

        $mensaje = $respuesta->json('error.message') ?? $respuesta->body();
        throw new Exception('Gemini respondio HTTP ' . $respuesta->status() . ': ' . mb_substr($mensaje, 0, 180));
    }

    private function esperaReintento($respuesta, $intento)
    {
        $retryAfter = $respuesta->header('Retry-After');
        if (is_numeric($retryAfter)) {
            return max(1, min(120, (int) $retryAfter));
        }

        $delay = $respuesta->json('error.details.0.retryDelay');
        if (is_string($delay) && preg_match('/^(\d+)/', $delay, $m)) {
            return max(1, min(120, (int) $m[1]));
        }

        return min(60, 10 * $intento);
    }

    // Vector de embeddings de un texto
    public function embedding($texto)
    {
        $modelo = $this->config('modelo_embeddings');
        $json = $this->post("models/$modelo:embedContent", [
            'content' => ['parts' => [['text' => $texto]]],
        ]);

        $vector = $json['embedding']['values'] ?? null;
        if (!$vector) {
            throw new Exception('La respuesta de embeddings no trae el vector.');
        }
        return $vector;
    }

    // Generacion de texto con salida JSON estructurada
    public function generarJson($prompt, array $esquema, $temperatura = 0)
    {
        $modelo = $this->config('modelo_llm');
        $json = $this->post("models/$modelo:generateContent", [
            'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
            'generationConfig' => [
                'temperature' => $temperatura,
                'responseMimeType' => 'application/json',
                'responseSchema' => $esquema,
            ],
        ]);

        $texto = $json['candidates'][0]['content']['parts'][0]['text'] ?? null;
        if ($texto === null) {
            throw new Exception('La respuesta del modelo llego vacia.');
        }

        $datos = json_decode($texto, true);
        if (!is_array($datos)) {
            throw new Exception('El modelo no devolvio un JSON valido.');
        }

        return ['datos' => $datos, 'texto' => $texto, 'tokens' => $json['usageMetadata'] ?? null];
    }
}
