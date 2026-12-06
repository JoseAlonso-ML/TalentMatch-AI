<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutenticacionTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;
    protected $seeder = DatabaseSeeder::class;

    public function test_sin_sesion_redirige_al_login()
    {
        $this->get('/panel')->assertRedirect('/login');
    }

    public function test_login_correcto()
    {
        $this->post('/login', ['correo' => 'admin@talentmatch.test', 'password' => 'Demo2026!'])
             ->assertRedirect('/panel');
        $this->assertAuthenticated();
    }

    public function test_login_con_contrasena_incorrecta()
    {
        $this->from('/login')->post('/login', ['correo' => 'admin@talentmatch.test', 'password' => 'otra'])
             ->assertRedirect('/login')->assertSessionHasErrors('correo');
        $this->assertGuest();
    }

    public function test_cuenta_inactiva_no_puede_entrar()
    {
        Usuario::where('correo', 'postulante1@demo.test')->update(['activo' => false]);
        $this->post('/login', ['correo' => 'postulante1@demo.test', 'password' => 'Demo2026!']);
        $this->assertGuest();
    }

    public function test_postulante_no_entra_a_modulos_de_admin_ni_reclutador()
    {
        $postulante = Usuario::where('correo', 'postulante1@demo.test')->first();
        $this->actingAs($postulante)->get('/empresas')->assertForbidden();
        $this->actingAs($postulante)->get('/ofertas')->assertForbidden();
        $this->actingAs($postulante)->get('/bitacora-ia')->assertForbidden();
    }

    public function test_reclutador_no_ve_ofertas_de_otra_empresa()
    {
        $reclutador = Usuario::where('correo', 'reclutador@techsolutions.test')->first();
        // la oferta 3 pertenece a InnovaFinanzas
        $this->actingAs($reclutador)->get('/ofertas/3')->assertForbidden();
    }

    public function test_registro_de_postulante_crea_usuario_y_perfil()
    {
        $this->post('/registro', [
            'nombres' => 'Prueba', 'apellidos' => 'Registro', 'correo' => 'nuevo@demo.test',
            'password' => 'Segura123', 'password_confirmation' => 'Segura123', 'titular' => 'Analista',
        ])->assertRedirect('/perfil');

        $u = Usuario::where('correo', 'nuevo@demo.test')->first();
        $this->assertTrue($u->esPostulante());
        $this->assertNotNull($u->perfil);
        $this->assertNotEquals('Segura123', $u->contrasena); // se guarda con hash
    }
}
