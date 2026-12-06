<?php

namespace App\Console\Commands;

use App\Models\EvaluacionExperta;
use App\Models\Oferta;
use App\Models\Perfil;
use App\Services\Matching\ServicioMatching;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

// Experimento preliminar: compara los metodos de matching contra las etiquetas
// de juicio experto (tabla evaluaciones_expertas) con Precision@K, Recall@K, nDCG@K y MRR.
//   php artisan talentmatch:experimento --metodos=palabras_clave,embeddings,llm --k=3
class ExperimentoMatching extends Command
{
    protected $signature = 'talentmatch:experimento
                            {--metodos=palabras_clave : metodos separados por coma (palabras_clave, embeddings, llm)}
                            {--k=3 : tamano del top-K}
                            {--pausa=0 : milisegundos de espera entre llamadas a la API (limite de cuota)}';

    protected $description = 'Evalua los metodos de matching con P@K, R@K, nDCG@K y MRR';

    public function handle(ServicioMatching $servicio)
    {
        $k = (int) $this->option('k');
        $metodos = array_map('trim', explode(',', $this->option('metodos')));
        $pausa = (int) $this->option('pausa');

        $etiquetas = EvaluacionExperta::all()->groupBy('id_oferta');
        if ($etiquetas->isEmpty()) {
            $this->error('No hay etiquetas en evaluaciones_expertas. Ejecuta php artisan db:seed');
            return 1;
        }

        $perfiles = Perfil::with('experiencias', 'formaciones')->get()->keyBy('id_perfil');
        $resumen = [];
        $detalle = [];

        foreach ($metodos as $metodo) {
            $this->info("== Metodo: $metodo ==");
            $metricas = ['p' => [], 'r' => [], 'ndcg' => [], 'rr' => [], 'tiempos' => []];

            foreach ($etiquetas as $idOferta => $lista) {
                $oferta = Oferta::find($idOferta);
                $relevancia = $lista->pluck('relevancia', 'id_perfil')->all();
                $scores = [];

                foreach ($relevancia as $idPerfil => $rel) {
                    try {
                        $r = $servicio->evaluar($metodo, $oferta, $perfiles[$idPerfil], null, 'experimento');
                    } catch (Exception $e) {
                        $this->error('Error: ' . $e->getMessage());
                        return 1;
                    }
                    $scores[$idPerfil] = $r['score'];
                    $metricas['tiempos'][] = $r['tiempo_ms'];
                    $detalle[] = [$metodo, $idOferta, $idPerfil, $rel, $r['score'], $r['tiempo_ms']];
                    if ($pausa > 0) {
                        usleep($pausa * 1000);
                    }
                }

                // ranking: mayor score primero (empate -> menor id, para que sea reproducible)
                uksort($scores, function ($a, $b) use ($scores) {
                    return $scores[$b] <=> $scores[$a] ?: $a <=> $b;
                });
                $ranking = array_keys($scores);

                $m = $this->metricas($ranking, $relevancia, $k);
                foreach (['p', 'r', 'ndcg', 'rr'] as $c) {
                    if ($m[$c] !== null) {
                        $metricas[$c][] = $m[$c];
                    }
                }
                $this->line(sprintf('  Oferta %d: top-%d = [%s]  P@K=%.3f  nDCG@K=%.3f', $idOferta, $k,
                    implode(', ', array_slice($ranking, 0, $k)), $m['p'], $m['ndcg']));
            }

            $resumen[$metodo] = [
                'ofertas' => count($etiquetas),
                'pares' => count($metricas['tiempos']),
                "P@$k" => $this->promedio($metricas['p']),
                "R@$k" => $this->promedio($metricas['r']),
                "nDCG@$k" => $this->promedio($metricas['ndcg']),
                'MRR' => $this->promedio($metricas['rr']),
                'tiempo_ms_promedio' => round(array_sum($metricas['tiempos']) / max(1, count($metricas['tiempos']))),
            ];
        }

        $this->newLine();
        $this->table(array_merge(['metodo'], array_keys(reset($resumen))),
            array_map(fn ($m, $v) => array_merge([$m], array_values($v)), array_keys($resumen), $resumen));

        // se guarda todo para poder reproducir y citar los resultados
        $nombre = 'experimentos/resultado_' . date('Ymd_His');
        Storage::disk('local')->put("$nombre.json", json_encode([
            'fecha' => date('c'), 'k' => $k, 'relevante_si' => 'relevancia = 2',
            'modelos' => ['llm' => config('services.gemini.modelo_llm'), 'embeddings' => config('services.gemini.modelo_embeddings')],
            'resumen' => $resumen,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $csv = "metodo,id_oferta,id_perfil,relevancia,score,tiempo_ms\n";
        foreach ($detalle as $d) {
            $csv .= implode(',', $d) . "\n";
        }
        Storage::disk('local')->put("$nombre.csv", $csv);

        $this->info("Resultados guardados en storage/app/private/$nombre.json y .csv");
        return 0;
    }

    // relevante (binario) = relevancia 2; nDCG usa la escala graduada 0-2
    private function metricas(array $ranking, array $relevancia, $k)
    {
        $top = array_slice($ranking, 0, $k);
        $totalRelevantes = count(array_filter($relevancia, fn ($r) => $r == 2));
        $relevantesTop = count(array_filter($top, fn ($id) => $relevancia[$id] == 2));

        $dcg = 0;
        foreach ($top as $i => $id) {
            $dcg += (pow(2, $relevancia[$id]) - 1) / log($i + 2, 2);
        }
        $ideal = $relevancia;
        rsort($ideal);
        $idcg = 0;
        foreach (array_slice($ideal, 0, $k) as $i => $rel) {
            $idcg += (pow(2, $rel) - 1) / log($i + 2, 2);
        }

        $rr = 0;
        foreach ($ranking as $i => $id) {
            if ($relevancia[$id] == 2) {
                $rr = 1 / ($i + 1);
                break;
            }
        }

        return [
            'p' => $relevantesTop / $k,
            'r' => $totalRelevantes > 0 ? $relevantesTop / $totalRelevantes : null,
            'ndcg' => $idcg > 0 ? $dcg / $idcg : null,
            'rr' => $totalRelevantes > 0 ? $rr : null,
        ];
    }

    private function promedio(array $valores)
    {
        return count($valores) ? round(array_sum($valores) / count($valores), 3) : null;
    }
}
