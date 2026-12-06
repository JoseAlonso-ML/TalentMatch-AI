<?php

namespace App\Services\Matching;

use App\Models\IaInteraccion;
use App\Models\Oferta;
use App\Models\Perfil;
use App\Models\Postulacion;
use Exception;
use InvalidArgumentException;

// Orquesta los 3 metodos y REGISTRA cada evaluacion en la tabla ia_interacciones
// (entrada, salida, modelo, parametros, tiempo y estado) para el experimento.
class ServicioMatching
{
    const METODOS = [
        'palabras_clave' => 'Línea base: palabras clave',
        'embeddings' => 'IA: embeddings (similitud semántica)',
        'llm' => 'IA: LLM con explicación',
    ];

    private $metodos;

    public function __construct(MetodoPalabrasClave $palabras, MetodoEmbeddings $embeddings, MetodoLLM $llm)
    {
        $this->metodos = [
            'palabras_clave' => $palabras,
            'embeddings' => $embeddings,
            'llm' => $llm,
        ];
    }

    public function metodo($nombre)
    {
        if (!isset($this->metodos[$nombre])) {
            throw new InvalidArgumentException("Metodo de matching no valido: $nombre");
        }
        return $this->metodos[$nombre];
    }

    // Evalua un perfil contra una oferta y guarda la interaccion
    public function evaluar($nombreMetodo, Oferta $oferta, Perfil $perfil, $idPostulacion = null, $origen = 'app')
    {
        $metodo = $this->metodo($nombreMetodo);
        $entradaOferta = $oferta->textoParaIA();
        $entradaPerfil = $perfil->textoParaIA();
        $inicio = microtime(true);

        $log = new IaInteraccion([
            'id_oferta' => $oferta->id_oferta,
            'id_perfil' => $perfil->id_perfil,
            'id_postulacion' => $idPostulacion,
            'metodo' => $nombreMetodo,
            'modelo' => '-',
            'entrada' => "OFERTA:\n$entradaOferta\n\nPERFIL:\n$entradaPerfil",
            'origen' => $origen,
        ]);

        try {
            $r = $metodo->evaluar($entradaOferta, $oferta->requisitos_tecnicos, $entradaPerfil);

            $log->fill([
                'modelo' => $r['modelo'],
                'parametros' => $r['parametros'],
                'salida' => $r['salida'],
                'score' => $r['score'],
                'estado' => 'ok',
            ]);
        } catch (Exception $e) {
            $log->fill([
                'modelo' => $nombreMetodo == 'llm' ? config('services.gemini.modelo_llm')
                          : ($nombreMetodo == 'embeddings' ? config('services.gemini.modelo_embeddings') : 'reglas-v1'),
                'estado' => 'error',
                'mensaje_error' => mb_substr($e->getMessage(), 0, 255),
            ]);
            $log->tiempo_ms = (int) round((microtime(true) - $inicio) * 1000);
            $log->save();
            throw $e;
        }

        $log->tiempo_ms = (int) round((microtime(true) - $inicio) * 1000);
        $log->save();

        $r['tiempo_ms'] = $log->tiempo_ms;
        $r['id_interaccion'] = $log->id_interaccion;
        return $r;
    }

    // Calcula el ranking de todas las postulaciones de una oferta y guarda el score
    public function rankearOferta($nombreMetodo, Oferta $oferta)
    {
        $resultados = ['ok' => 0, 'errores' => []];

        $postulaciones = $oferta->postulaciones()->with('perfil.experiencias', 'perfil.formaciones')->get();

        foreach ($postulaciones as $p) {
            try {
                $r = $this->evaluar($nombreMetodo, $oferta, $p->perfil, $p->id_postulacion);

                $explicacion = $r['explicacion'];
                if ($r['coincidencias']) {
                    $explicacion .= ' Cumple: ' . implode(', ', $r['coincidencias']) . '.';
                }
                if ($r['brechas']) {
                    $explicacion .= ' Le falta: ' . implode(', ', $r['brechas']) . '.';
                }

                $p->update([
                    'score_matching' => $r['score'],
                    'metodo_ia' => $nombreMetodo,
                    'explicacion_ia' => $explicacion,
                ]);
                $resultados['ok']++;
            } catch (Exception $e) {
                $resultados['errores'][] = $e->getMessage();
                // si la API falla (clave, cuota, red) no tiene sentido seguir llamando
                if ($nombreMetodo != 'palabras_clave') {
                    break;
                }
            }
        }

        return $resultados;
    }
}
