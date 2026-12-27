<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Services\GeminiTicketClassifierService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class ClassifyTicketJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    public function __construct(
        public Ticket $ticket
    ) {}

    /**
     * Recebe o ticket pendente de classificação e injeta o GeminiTicketClassifierService.
     * Chama a API de IA para obter categoria e prioridade estruturadas.
     * Atualiza o ticket no PostgreSQL com o status 'classified' e salva o jsonb em ai_metadata.
     */
    public function handle(GeminiTicketClassifierService $classifier): void
    {
        $result = $classifier->classify(
            $this->ticket->subject,
            $this->ticket->description
        );

        $this->ticket->update([
            'classification_status' => 'classified',
            'category' => $result['category'],
            'priority' => $result['priority'],
            'ai_metadata' => [
                'model' => config('services.gemini.model'),
                'classified_at' => now()->toIso8601String(),
                'raw' => $result['raw_response'],
            ],
        ]);
    }

    /**
     * Acionado automaticamente pelo Laravel após esgotar todas as 3 tentativas de retry.
     * Registra o motivo da falha no campo ai_metadata sem perder o ticket do cliente.
     * Marca o ticket como 'manual_review' para que um técnico faça a triagem manualmente.
     */
    public function failed(?Throwable $exception): void
    {
        $this->ticket->update([
            'classification_status' => 'manual_review',
            'ai_metadata' => [
                'error' => $exception?->getMessage(),
                'failed_at' => now()->toIso8601String(),
            ],
        ]);
    }
}
