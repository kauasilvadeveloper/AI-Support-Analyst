<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReplyTicketRequest;
use App\Mail\TicketReplyMail;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class TicketController extends Controller
{
    /**
     * Recebe os parâmetros opcionais de filtro (status, category, priority) via query string.
     * Monta a query Eloquent com eager loading (customer, assignee) para evitar N+1 e aplica os filtros.
     * Retorna a view agent.tickets.index com os tickets paginados.
     */
    public function index(Request $request): View
    {
        $tickets = Ticket::query()
            ->with(['customer', 'assignee'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')))
            ->when($request->filled('priority'), fn ($query) => $query->where('priority', $request->string('priority')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('agent.tickets.index', compact('tickets'));
    }

    /**
     * Recebe o Ticket via Route Model Binding.
     * Carrega cliente, técnico responsável e histórico de mensagens com seus autores.
     * Retorna a view agent.tickets.show com todos os detalhes do chamado.
     */
    public function show(Ticket $ticket): View
    {
        $ticket->load(['customer', 'assignee', 'messages.author']);

        return view('agent.tickets.show', compact('ticket'));
    }

    /**
     * Recebe a ReplyTicketRequest validada e o Ticket alvo.
     * Registra a resposta no histórico, atribui o técnico ao chamado e envia o e-mail formatado via Mailable.
     * Atualiza o status (se informado) e redireciona de volta com feedback de sucesso.
     */
    public function reply(ReplyTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $message = $ticket->messages()->create([
            'user_id' => $request->user()->id,
            'body' => $request->validated('body'),
            'is_sent_by_email' => true,
        ]);

        $ticket->update([
            'assigned_to' => $ticket->assigned_to ?? $request->user()->id,
            'status' => $request->validated('status') ?? 'in_progress',
        ]);

        $ticket->load('customer');

        Mail::to($ticket->customer->email)->send(new TicketReplyMail($ticket, $message));

        return redirect()
            ->route('agent.tickets.show', $ticket)
            ->with('status', 'Resposta registrada e e-mail enviado ao cliente!');
    }
}
