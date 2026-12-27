<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Prepara dados de um novo cliente para o fluxo de registro.
 * Envia POST para /register e verifica a criação no banco e autenticação da sessão.
 * Confirma redirecionamento para /dashboard e role='customer' forçada por segurança.
 */
it('allows a customer to register', function () {
    $response = $this->post('/register', [
        'name' => 'Maria Cliente',
        'email' => 'maria@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'email' => 'maria@example.com',
        'role' => 'customer',
    ]);
});

/**
 * Cria um usuário no banco com senha conhecida.
 * Envia POST para /login com credenciais válidas.
 * Garante autenticação e redirecionamento para /dashboard.
 */
it('allows a user to login with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'joao@example.com',
        'password' => Hash::make('secret123'),
    ]);

    $response = $this->post('/login', [
        'email' => 'joao@example.com',
        'password' => 'secret123',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($user);
});

/**
 * Autentica um usuário na sessão de teste.
 * Dispara POST para /logout.
 * Confirma encerramento da sessão e redirecionamento para /login.
 */
it('allows an authenticated user to logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $response->assertRedirect('/login');
    $this->assertGuest();
});
