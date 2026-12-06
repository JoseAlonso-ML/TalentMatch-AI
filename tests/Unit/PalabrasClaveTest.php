<?php

namespace Tests\Unit;

use App\Services\Matching\MetodoEmbeddings;
use App\Services\Matching\MetodoPalabrasClave;
use App\Services\Matching\ClienteGemini;
use PHPUnit\Framework\TestCase;

class PalabrasClaveTest extends TestCase
{
    public function test_cuenta_requisitos_encontrados()
    {
        $m = new MetodoPalabrasClave();
        $r = $m->evaluar('', 'PHP, Laravel, MySQL, Docker', 'Sé PHP y Laravel, también MySQL.');

        $this->assertEquals(75.0, $r['score']);
        $this->assertEquals(['Docker'], $r['brechas']);
    }

    public function test_ignora_tildes_y_mayusculas()
    {
        $m = new MetodoPalabrasClave();
        $r = $m->evaluar('', 'Estadística, Python', 'ESTADISTICA descriptiva y python');

        $this->assertEquals(100.0, $r['score']);
    }

    public function test_la_linea_base_no_reconoce_sinonimos()
    {
        // limitacion que justifica usar IA: "servicios RESTful" no es literalmente "APIs REST"
        $m = new MetodoPalabrasClave();
        $r = $m->evaluar('', 'APIs REST', 'Desarrollo de servicios web RESTful');

        $this->assertEquals(0.0, $r['score']);
    }

    public function test_similitud_coseno()
    {
        $e = new MetodoEmbeddings(new ClienteGemini());
        $this->assertEqualsWithDelta(1.0, $e->coseno([1, 2, 3], [2, 4, 6]), 0.0001);
        $this->assertEqualsWithDelta(0.0, $e->coseno([1, 0], [0, 1]), 0.0001);
    }
}
