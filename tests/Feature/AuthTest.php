<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_paginas_de_login_y_registro_cargan(): void
    {
        $this->get('/login')->assertOk()->assertSee('Iniciar sesión');
        $this->get('/register')->assertOk()->assertSee('Crear cuenta');
    }

    public function test_el_panel_exige_sesion(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_registro_crea_usuario_e_inicia_sesion(): void
    {
        config(['app.server_name' => 'Servidor-1']);

        $this->post('/register', [
            'name' => 'Ana',
            'email' => 'ana@test.com',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'ana@test.com']);
        $this->assertSame('Servidor-1', session('login_server'));
    }

    public function test_login_correcto_muestra_tarjeta_del_servidor(): void
    {
        config(['app.server_name' => 'Servidor-1']);
        $user = User::factory()->create(['password' => bcrypt('secreto123')]);

        $this->post('/login', ['email' => $user->email, 'password' => 'secreto123'])
            ->assertRedirect('/dashboard');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Estás en el servidor')
            ->assertSee('Servidor-1')
            ->assertDontSee('El balanceador te cambió de servidor');
    }

    public function test_login_incorrecto_muestra_error(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'mala'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_avisa_cuando_el_balanceador_cambia_de_servidor(): void
    {
        $user = User::factory()->create();
        config(['app.server_name' => 'Servidor-2']);

        $this->actingAs($user)
            ->withSession(['login_server' => 'Servidor-1'])
            ->get('/dashboard')
            ->assertSee('Servidor-2')
            ->assertSee('El balanceador te cambió de servidor');
    }

    public function test_logout(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }
}
