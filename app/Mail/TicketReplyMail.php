<?php

namespace App\Mail;

use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Ticket $ticket,
        public TicketMessage $ticketMessage,
    ) {}

    /**
     * Recebe o ticket associado à resposta do técnico.
     * Define o assunto do e-mail com o ID e título do chamado para facilitar o rastreio.
     * Retorna o Envelope configurado para o disparo SMTP.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[Ticket #{$this->ticket->id}] Resposta: {$this->ticket->subject}",
        );
    }

    /**
     * Prepara os dados do ticket e da mensagem que serão exibidos no e-mail.
     * Aponta para o template Blade estilizado em emails.ticket-reply.
     * Retorna o objeto Content pronto para renderização HTML.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-reply',
        );
    }
}
