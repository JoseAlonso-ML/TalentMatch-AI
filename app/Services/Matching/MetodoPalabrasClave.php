<?php

namespace App\Services\Matching;

// LINEA BASE (no es IA): cuenta cuantos requisitos de la oferta aparecen
// literalmente en el perfil. Sirve para comparar contra los metodos de IA.
class MetodoPalabrasClave
{
    // palabras que no aportan al matching
    private $vacias = ['de', 'la', 'el', 'en', 'y', 'o', 'a', 'con', 'para', 'por', 'del', 'los', 'las', 'un',
                       'una', 'al', 'se', 'su', 'sus', 'experiencia', 'minima', 'manejo', 'conocimiento',
                       'conocimientos', 'anos', 'ano', 'nivel', 'basico', 'avanzado', 'uso', 'e', 'que'];

    public function nombre()
    {
        return 'palabras_clave';
    }

    public function evaluar($textoOferta, $requisitos, $textoPerfil)
    {
        $palabrasPerfil = $this->palabras($textoPerfil);

        // cada requisito separado por coma, punto y coma o "/" es un termino
        $terminos = preg_split('/[,;\/\.\n]+/', $requisitos);
        $encontrados = [];
        $faltantes = [];

        foreach ($terminos as $termino) {
            $palabras = $this->palabras($termino);
            if (count($palabras) == 0) {
                continue;
            }
            // el termino cuenta si TODAS sus palabras importantes estan en el perfil
            $esta = count(array_diff($palabras, $palabrasPerfil)) == 0;
            if ($esta) {
                $encontrados[] = trim($termino);
            } else {
                $faltantes[] = trim($termino);
            }
        }

        $total = count($encontrados) + count($faltantes);
        $score = $total > 0 ? round(count($encontrados) * 100 / $total, 2) : 0;

        return [
            'score' => $score,
            'coincidencias' => $encontrados,
            'brechas' => $faltantes,
            'explicacion' => 'Coincidencia literal de ' . count($encontrados) . ' de ' . $total . ' requisitos.',
            'modelo' => 'reglas-v1',
            'salida' => json_encode(['encontrados' => $encontrados, 'faltantes' => $faltantes], JSON_UNESCAPED_UNICODE),
            'parametros' => ['separadores' => ', ; / .', 'regla' => 'todas las palabras del termino'],
        ];
    }

    // minusculas, sin tildes, sin signos y sin palabras vacias
    public function palabras($texto)
    {
        $texto = mb_strtolower($texto);
        $texto = strtr($texto, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n', 'ü' => 'u']);
        $texto = preg_replace('/[^a-z0-9#\+]+/', ' ', $texto);
        $lista = array_filter(explode(' ', $texto), function ($p) {
            return $p != '' && !in_array($p, $this->vacias);
        });
        return array_values(array_unique($lista));
    }
}
