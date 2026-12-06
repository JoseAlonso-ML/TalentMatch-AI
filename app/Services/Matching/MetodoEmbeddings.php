<?php

namespace App\Services\Matching;

// IA - Metodo 1: similitud semantica con embeddings de Gemini.
// Convierte oferta y perfil en vectores y calcula la similitud coseno.
class MetodoEmbeddings
{
    private $gemini;
    private $cache = []; // evita pedir dos veces el mismo vector en una ejecucion

    public function __construct(ClienteGemini $gemini)
    {
        $this->gemini = $gemini;
    }

    public function nombre()
    {
        return 'embeddings';
    }

    public function evaluar($textoOferta, $requisitos, $textoPerfil)
    {
        $vOferta = $this->vector($textoOferta);
        $vPerfil = $this->vector($textoPerfil);

        $coseno = $this->coseno($vOferta, $vPerfil);
        $score = round(max(0, $coseno) * 100, 2);

        return [
            'score' => $score,
            'coincidencias' => [],
            'brechas' => [],
            'explicacion' => 'Similitud semantica (coseno) entre oferta y perfil: ' . number_format($coseno, 4) . '.',
            'modelo' => config('services.gemini.modelo_embeddings'),
            'salida' => json_encode(['coseno' => $coseno, 'dimensiones' => count($vOferta)]),
            'parametros' => ['similitud' => 'coseno', 'dimensiones' => count($vOferta)],
        ];
    }

    private function vector($texto)
    {
        $clave = md5($texto);
        if (!isset($this->cache[$clave])) {
            $this->cache[$clave] = $this->gemini->embedding($texto);
        }
        return $this->cache[$clave];
    }

    public function coseno(array $a, array $b)
    {
        $punto = 0;
        $normaA = 0;
        $normaB = 0;
        foreach ($a as $i => $valor) {
            $punto += $valor * $b[$i];
            $normaA += $valor * $valor;
            $normaB += $b[$i] * $b[$i];
        }
        if ($normaA == 0 || $normaB == 0) {
            return 0;
        }
        return $punto / (sqrt($normaA) * sqrt($normaB));
    }
}
