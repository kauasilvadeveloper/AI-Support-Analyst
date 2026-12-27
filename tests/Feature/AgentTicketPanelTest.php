<?php

use App\Mail\TicketReplyMail;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

/**
 * Cria um cliente comum e tenta acessar o painel técnico.
 * Envia GET para /agent/tickets autenticado como customer.
 * Confirma bloqueio com HTTP 403 pelo middleware EnsureUserIsAgent.
 */
it('forbids customers from accessing the agent ticket panel', function () {
    $customer = User::factory()->create(['role' => 'customer']);

    $this->actingAs($customer)
        ->get('/agent/tickets')
        ->assertForbidden();
});

/**
 * Cria um técnico, um cliente e dois tickets com prioridades distintas.
 * Filtra a listagem por priority=high.
 * Garante que apenas o ticket correspondente aparece na view.
 */
it('filters tickets by priority for agents', function () {
    $agent = User::factory()->create(['role' => 'agent']);
    $customer = User::factory()->create(['role' => 'customer']);

    $highTicket = Ticket::create([
        'user_id' => $customer->id,
        'subject' => 'Sistema fora do ar',
        'description' => 'Erro 500 ao acessar a página inicial.',
        'status' => 'open',
        'classification_status' => 'classified',
        'category' => 'Técnico',
        'priority' => 'high',
    ]);

    $lowTicket = Ticket::create([
        'user_id' => $customer->id,
        'subject' => 'Dúvida sobre senha',
        'description' => 'Onde altero minha foto de perfil?',
        'status' => 'open',
        'classification_status' => 'classified',
        'category' => 'Dúvida Geral',
        'priority' => 'low',
    ]);

    $this->actingAs($agent)
        ->get('/agent/tickets?priority=high')
        ->assertOk()
        ->assertSee($highTicket->subject)
        ->assertDontSee($lowTicket->subject);
});

/**
 * Ativa Mail::fake() e autentica um técnico para responder um ticket.
 * Envia POST para /agent/tickets/{ticket}/reply com texto válido e status 'resolved'.
 * Valida gravação em ticket_messages, atualização do ticket e disparo do TicketReplyMail ao cliente.
 */
it('records a reply, updates ticket status, and sends a formatted email', function () {
    Mail::fake();

    $agent = User::factory()->create(['role' => 'agent']);
    $customer = User::factory()->create(['role' => 'customer']);

    $ticket = Ticket::create([
        'user_id' => $customer->id,
        'subject' => 'Fatura incorreta',
        'description' => 'O valor cobrado está acima do contratado.',
        'status' => 'open',
        'classification_status' => 'classified',
        'category' => 'Financeiro',
        'priority' => 'high',
    ]);

    $this->actingAs($agent)
        ->post("/agent/tickets/{$ticket->id}/reply", [
            'body' => 'Corrigimos o valor da sua fatura e enviamos o boleto atualizado.',
            'status' => 'resolved',
        ])
        ->assertRedirect("/agent/tickets/{$ticket->id}");

    $ticket->refresh();

    expect($ticket->status)->toBe('resolved')
        ->and($ticket->assigned_to)->toBe($agent->id);

    $this->assertDatabaseHas('ticket_messages', [
        'ticket_id' => $ticket->id,
        'user_id' => $agent->id,
        'is_sent_by_email' => true,
    ]);

    Mail::assertSent(TicketReplyMail::class, fn ($mail) => $mail->hasTo($customer->email));
});
