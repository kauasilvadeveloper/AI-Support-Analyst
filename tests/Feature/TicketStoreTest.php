<?php

use App\Jobs\ClassifyTicketJob;
use App\Models\User;
use Illuminate\Support\Facades\Queue;

/**
 * Simula um visitante não autenticado tentando abrir um ticket.
 * Envia POST para /tickets sem sessão ativa.
 * Confirma redirecionamento para a rota /login.
 */
it('redirects guests to login when creating a ticket', function () {
    $response = $this->post('/tickets', [
        'subject' => 'Erro no login',
        'description' => 'Não consigo acessar minha conta há dois dias.',
    ]);

    $response->assertRedirect('/login');
});

/**
 * Autentica um cliente e ativa Queue::fake() para não chamar a fila real.
 * Envia um ticket válido via POST /tickets.
 * Garante persistência com status 'pending' e despacho do ClassifyTicketJob.
 */
it('stores a ticket and dispatches ClassifyTicketJob', function () {
    Queue::fake();

    $customer = User::factory()->create(['role' => 'customer']);

    $response = $this->actingAs($customer)->post('/tickets', [
        'subject' => 'Cobrança duplicada',
        'description' => 'Fui cobrado duas vezes na fatura deste mês.',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('tickets', [
        'user_id' => $customer->id,
        'subject' => 'Cobrança duplicada',
        'status' => 'open',
        'classification_status' => 'pending',
    ]);

    Queue::assertPushed(ClassifyTicketJob::class);
});
