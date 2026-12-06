<?php

namespace App\Services\Matching;

// IA - Metodo 2: un LLM (Gemini) lee la oferta y el perfil y devuelve
// un score de 0 a 100 con las coincidencias, brechas y una explicacion.
class MetodoLLM
{
    const VERSION_PROMPT = 'v1';

    private $gemini;

    public function __construct(ClienteGemini $gemini)
    {
        $this->gemini = $gemini;
    }

    public function nombre()
    {
        return 'llm';
    }

    public function prompt($textoOferta, $textoPerfil)
    {
        return "Eres un reclutador tecnico. Evalua que tan adecuado es el CANDIDATO para la OFERTA.\n"
             . "Reglas:\n"
             . "- Considera habilidades equivalentes o sinonimos (por ejemplo, 'servicios RESTful' equivale a 'APIs REST').\n"
             . "- No inventes informacion que no este en el perfil.\n"
             . "- score: entero de 0 a 100 (0 = nada adecuado, 100 = cumple todo).\n"
             . "- coincidencias: requisitos que el candidato cumple. brechas: requisitos que no cumple.\n"
             . "- explicacion: maximo 3 oraciones en espanol.\n\n"
             . "OFERTA:\n$textoOferta\n\nCANDIDATO:\n$textoPerfil";
    }

    public function evaluar($textoOferta, $requisitos, $textoPerfil)
    {
        $esquema = [
            'type' => 'OBJECT',
            'properties' => [
                'score' => ['type' => 'INTEGER'],
                'coincidencias' => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                'brechas' => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                'explicacion' => ['type' => 'STRING'],
            ],
            'required' => ['score', 'coincidencias', 'brechas', 'explicacion'],
        ];

        $r = $this->gemini->generarJson($this->prompt($textoOferta, $textoPerfil), $esquema, 0);
        $d = $r['datos'];

        return [
            'score' => max(0, min(100, (float) ($d['score'] ?? 0))),
            'coincidencias' => $d['coincidencias'] ?? [],
            'brechas' => $d['brechas'] ?? [],
            'explicacion' => $d['explicacion'] ?? '',
            'modelo' => config('services.gemini.modelo_llm'),
            'salida' => $r['texto'],
            'parametros' => ['temperatura' => 0, 'prompt' => self::VERSION_PROMPT, 'formato' => 'json schema',
                             'tokens' => $r['tokens']],
        ];
    }
}
