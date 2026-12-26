<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'body',
        'is_sent_by_email',
    ];

    protected function casts(): array
    {
        return [
            'is_sent_by_email' => 'boolean',
        ];
    }

    /**
     * Mapeia a mensagem para o ticket ao qual pertence.
     * Associa TicketMessage.ticket_id a Ticket.id.
     * Retorna o Model Ticket pai.
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Mapeia o autor da mensagem (cliente ou técnico).
     * Associa TicketMessage.user_id a User.id.
     * Retorna o Model User que enviou a resposta.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
