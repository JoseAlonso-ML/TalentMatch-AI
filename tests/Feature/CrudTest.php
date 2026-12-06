<?php

namespace Tests\Feature;

use App\Models\Empresa;
use App\Models\IaInteraccion;
use App\Models\Oferta;
use App\Models\Postulacion;
use App\Models\Usuario;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CrudTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;
    protected $seeder = DatabaseSeeder::class;

    private function usuario($correo)
    {
        return Usuario::where('correo', $correo)->first();
    }

    public function test_admin_crea_empresa_y_valida_ruc()
    {
        $admin = $this->usuario('admin@talentmatch.test');

        $this->actingAs($admin)->post('/empresas', ['razon_social' => 'Nueva SAC', 'ruc' => '20123456789'])
             ->assertRedirect('/empresas');
        $this->assertDatabaseHas('empresas', ['ruc' => '20123456789']);

        // RUC repetido y RUC con 8 digitos
        $this->actingAs($admin)->post('/empresas', ['razon_social' => 'Otra', 'ruc' => '20123456789'])->assertSessionHasErrors('ruc');
        $this->actingAs($admin)->post('/empresas', ['razon_social' => 'Otra', 'ruc' => '12345678'])->assertSessionHasErrors('ruc');
    }

    public function test_no_se_elimina_empresa_con_ofertas()
    {
        $this->actingAs($this->usuario('admin@talentmatch.test'))->delete('/empresas/1');
        $this->assertDatabaseHas('empresas', ['id_empresa' => 1]);
    }

    public function test_reclutador_publica_edita_y_elimina_oferta()
    {
        $rec = $this->usuario('reclutador@techsolutions.test');
        $datos = ['titulo' => 'QA Tester', 'descripcion' => 'Pruebas funcionales y automatizadas de aplicaciones web.',
                  'requisitos_tecnicos' => 'Selenium, Cypress, SQL', 'modalidad' => 'Remoto', 'estado' => 'Activa'];

        $this->actingAs($rec)->post('/ofertas', $datos);
        $oferta = Oferta::where('titulo', 'QA Tester')->first();
        $this->assertEquals($rec->id_empresa, $oferta->id_empresa);

        $this->actingAs($rec)->put('/ofertas/' . $oferta->id_oferta, array_merge($datos, ['titulo' => 'QA Senior']));
        $this->assertDatabaseHas('ofertas', ['id_oferta' => $oferta->id_oferta, 'titulo' => 'QA Senior']);

        $this->actingAs($rec)->delete('/ofertas/' . $oferta->id_oferta);
        $this->assertDatabaseMissing('ofertas', ['id_oferta' => $oferta->id_oferta]);
    }

    public function test_oferta_con_postulantes_se_cierra_en_vez_de_borrarse()
    {
        $this->actingAs($this->usuario('reclutador@techsolutions.test'))->delete('/ofertas/1');
        $this->assertDatabaseHas('ofertas', ['id_oferta' => 1, 'estado' => 'Cerrada']);
    }

    public function test_postulante_no_puede_postular_dos_veces()
    {
        $p = $this->usuario('postulante1@demo.test'); // ya postulo a la oferta 1 (seeder)
        $this->actingAs($p)->post('/bolsa/1/postular')->assertSessionHas('error');
        $this->assertEquals(1, Postulacion::where('id_oferta', 1)->where('id_perfil', $p->perfil->id_perfil)->count());
    }

    public function test_postulante_postula_y_retira()
    {
        $p = $this->usuario('postulante1@demo.test');
        $this->actingAs($p)->post('/bolsa/2/postular')->assertRedirect('/mis-postulaciones');
        $post = Postulacion::where('id_oferta', 2)->where('id_perfil', $p->perfil->id_perfil)->first();
        $this->assertNotNull($post);

        $this->actingAs($p)->delete('/mis-postulaciones/' . $post->id_postulacion);
        $this->assertDatabaseMissing('postulaciones', ['id_postulacion' => $post->id_postulacion]);
    }

    public function test_postulante_no_retira_postulacion_ajena()
    {
        $ajena = Postulacion::where('id_perfil', '!=', $this->usuario('postulante1@demo.test')->perfil->id_perfil)->first();
        $this->actingAs($this->usuario('postulante1@demo.test'))
             ->delete('/mis-postulaciones/' . $ajena->id_postulacion)->assertForbidden();
    }

    public function test_cv_solo_acepta_pdf()
    {
        $p = $this->usuario('postulante1@demo.test');
        $this->actingAs($p)->put('/perfil', [
            'titular' => 'Dev', 'habilidades' => 'PHP, Laravel',
            'cv' => \Illuminate\Http\UploadedFile::fake()->create('cv.docx', 100),
        ])->assertSessionHasErrors('cv');
    }

    public function test_reclutador_dueno_descarga_cv_pero_reclutador_ajeno_recibe_403()
    {
        Storage::fake('local');

        // Postulacion a la oferta 1 (TechSolutions)
        $postulacion = Postulacion::where('id_oferta', 1)->firstOrFail();
        Storage::disk('local')->put('cv/prueba.pdf', "%PDF-1.4 contenido de prueba\n%%EOF");
        $postulacion->perfil->update(['archivo_cv' => 'cv/prueba.pdf']);

        // El reclutador duenio de la oferta puede descargar el CV
        $this->actingAs($this->usuario('reclutador@techsolutions.test'))
             ->get('/postulaciones/' . $postulacion->id_postulacion . '/cv')
             ->assertOk()
             ->assertDownload();

        // Un reclutador de otra empresa NO puede acceder (403)
        $this->actingAs($this->usuario('reclutador@innovafinanzas.test'))
             ->get('/postulaciones/' . $postulacion->id_postulacion . '/cv')
             ->assertForbidden();
    }

    public function test_bitacora_muestra_grafico_comparativo_por_metodo()
    {
        IaInteraccion::create(['metodo' => 'palabras_clave', 'modelo' => 'linea-base', 'entrada' => 'a',
            'score' => 10, 'tiempo_ms' => 1, 'estado' => 'ok', 'origen' => 'experimento']);
        IaInteraccion::create(['metodo' => 'embeddings', 'modelo' => 'gemini-embedding-2', 'entrada' => 'b',
            'score' => 70, 'tiempo_ms' => 500, 'estado' => 'ok', 'origen' => 'experimento']);
        IaInteraccion::create(['metodo' => 'llm', 'modelo' => 'gemini-3.5-flash-lite', 'entrada' => 'c',
            'score' => 30, 'tiempo_ms' => 5000, 'estado' => 'ok', 'origen' => 'experimento']);

        $this->actingAs($this->usuario('admin@talentmatch.test'))
             ->get('/bitacora-ia')
             ->assertOk()
             ->assertSee('Gráfico comparativo por método')
             ->assertSee('Score promedio')
             ->assertSee('Tiempo promedio (ms)')
             ->assertSee('palabras_clave')
             ->assertSee('embeddings')
             ->assertSee('llm');
    }

    public function test_xss_se_escapa_en_las_vistas()
    {
        $admin = $this->usuario('admin@talentmatch.test');
        Empresa::create(['razon_social' => '<script>alert(1)</script>', 'ruc' => '20999999999']);
        $this->actingAs($admin)->get('/empresas')
             ->assertDontSee('<script>alert(1)</script>', false)
             ->assertSee('&lt;script&gt;', false);
    }
}
