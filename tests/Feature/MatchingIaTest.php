<?php

namespace Tests\Feature;

use App\Models\IaInteraccion;
use App\Models\Postulacion;
use App\Models\Usuario;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

// La API de Gemini se simula con Http::fake: asi se prueba el flujo
// (peticion, parseo, guardado y bitacora) sin gastar cuota ni exponer claves.
class MatchingIaTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;
    protected $seeder = DatabaseSeeder::class;

    private function reclutador()
    {
        return Usuario::where('correo', 'reclutador@techsolutions.test')->first();
    }

    public function test_linea_base_calcula_ranking_y_registra_interacciones()
    {
        $this->actingAs($this->reclutador())->post('/ofertas/1/matching', ['metodo' => 'palabras_clave'])
             ->assertSessionHas('ok');

        $this->assertEquals(0, Postulacion::where('id_oferta', 1)->whereNull('score_matching')->count());
        $this->assertEquals(5, IaInteraccion::where('metodo', 'palabras_clave')->count());
    }

    public function test_llm_guarda_score_explicacion_y_bitacora()
    {
        Http::fake([
            '*:generateContent' => Http::response(['candidates' => [['content' => ['parts' => [['text' =>
                json_encode(['score' => 87, 'coincidencias' => ['PHP', 'Laravel'], 'brechas' => ['Docker'],
                             'explicacion' => 'Cumple casi todo.'])]]]]],
                'usageMetadata' => ['totalTokenCount' => 321]]),
        ]);

        $this->actingAs($this->reclutador())->post('/ofertas/1/matching', ['metodo' => 'llm'])->assertSessionHas('ok');

        $p = Postulacion::where('id_oferta', 1)->first();
        $this->assertEquals(87, $p->score_matching);
        $this->assertEquals('llm', $p->metodo_ia);
        $this->assertStringContainsString('Cumple casi todo', $p->explicacion_ia);

        // la clave va en la cabecera, no en la URL, y la entrada no lleva datos personales
        Http::assertSent(function (Request $r) {
            return $r->hasHeader('x-goog-api-key') && !str_contains($r->url(), 'key=')
                && !str_contains($r->body(), '@demo.test');
        });

        $log = IaInteraccion::where('metodo', 'llm')->first();
        $this->assertEquals('ok', $log->estado);
        $this->assertStringNotContainsString('clave-de-prueba', json_encode($log->toArray()));
    }

    public function test_embeddings_usa_similitud_coseno()
    {
        Http::fake(['*:embedContent' => Http::response(['embedding' => ['values' => [0.6, 0.8, 0.0]]])]);

        $this->actingAs($this->reclutador())->post('/ofertas/1/matching', ['metodo' => 'embeddings']);

        // vectores iguales -> coseno 1 -> score 100
        $this->assertEquals(100, Postulacion::where('id_oferta', 1)->first()->score_matching);
    }

    public function test_error_de_la_api_se_muestra_y_se_registra()
    {
        Http::fake(['*' => Http::response(['error' => ['message' => 'API key not valid']], 400)]);

        $this->actingAs($this->reclutador())->post('/ofertas/1/matching', ['metodo' => 'llm'])
             ->assertSessionHas('error');

        $this->assertDatabaseHas('ia_interacciones', ['metodo' => 'llm', 'estado' => 'error']);
        $this->assertEquals(0, Postulacion::where('id_oferta', 1)->whereNotNull('score_matching')->count());
    }

    public function test_metodo_invalido_es_rechazado()
    {
        $this->actingAs($this->reclutador())->post('/ofertas/1/matching', ['metodo' => 'magia'])
             ->assertSessionHasErrors('metodo');
    }
}
