<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'assigned_to',
        'subject',
        'description',
        'status',
        'classification_status',
        'category',
        'priority',
        'ai_metadata',
    ];

    /**
     * Define as conversões automáticas de atributos do Eloquent.
     * Converte o jsonb ai_metadata do PostgreSQL para array PHP automaticamente.
     * Garante leitura e escrita tipadas sem precisar usar json_decode/json_encode manualmente.
     */
    protected function casts(): array
    {
        return [
            'ai_metadata' => 'array',
        ];
    }

    /**
     * Mapeia o autor (cliente) que abriu o ticket.
     * Associa Ticket.user_id a User.id.
     * Retorna o Model User correspondente ao cliente.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Mapeia o técnico responsável pelo atendimento.
     * Associa Ticket.assigned_to a User.id (pode ser nulo).
     * Retorna o Model User do técnico ou null.
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Mapeia todo o histórico de respostas do chamado.
     * Busca mensagens relacionadas ordenadas cronologicamente.
     * Retorna a lista de TicketMessage pertencentes ao ticket.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class)->orderBy('created_at');
    }
}
