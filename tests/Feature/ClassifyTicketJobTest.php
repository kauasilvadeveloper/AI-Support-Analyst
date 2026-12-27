<?php

use App\Jobs\ClassifyTicketJob;
use App\Models\Ticket;
use App\Models\User;
use App\Services\GeminiTicketClassifierService;
use Illuminate\Support\Facades\Http;

/**
 * Cria um ticket pendente e configura Http::fake() simulando o JSON do Gemini.
 * Executa o  handle() do ClassifyTicketJob diretamente.
 * Verifica se o ticket foi atualizado com category, priority e classification_status='classified'.
 */
it('classifies a ticket using the gemini api response', function () {
    config()->set('services.gemini.api_key', 'fake-api-key');
    config()->set('services.gemini.model', 'gemini-2.5-flash');

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            ['text' => json_encode(['category' => 'Financeiro', 'priority' => 'high'])],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $user = User::factory()->create();
    $ticket = Ticket::create([
        'user_id' => $user->id,
        'subject' => 'Cobrança duplicada',
        'description' => 'Fui cobrado duas vezes na fatura deste mês.',
        'status' => 'open',
        'classification_status' => 'pending',
    ]);

    $job = new ClassifyTicketJob($ticket);
    $job->handle(app(GeminiTicketClassifierService::class));

    $ticket->refresh();

    expect($ticket->classification_status)->toBe('classified')
        ->and($ticket->category)->toBe('Financeiro')
        ->and($ticket->priority)->toBe('high');
});

/**
 * Cria um ticket pendente e simula uma exceção após esgotar retries.
 * Chama a function failed() do ClassifyTicketJob diretamente.
 * Confirma que o ticket recebe fallback para 'manual_review' registrando o erro em ai_metadata.
 */
it('marks ticket for manual_review when job fails', function () {
    $user = User::factory()->create();
    $ticket = Ticket::create([
        'user_id' => $user->id,
        'subject' => 'Erro desconhecido',
        'description' => 'A tela fica branca ao clicar em salvar.',
        'status' => 'open',
        'classification_status' => 'pending',
    ]);

    $job = new ClassifyTicketJob($ticket);
    $job->failed(new RuntimeException('Gemini timeout'));

    $ticket->refresh();

    expect($ticket->classification_status)->toBe('manual_review')
        ->and($ticket->ai_metadata['error'])->toBe('Gemini timeout');
});
