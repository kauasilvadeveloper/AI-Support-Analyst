<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Jobs\ClassifyTicketJob;
use Illuminate\Http\RedirectResponse;

class TicketController extends Controller
{
    /**
     * Começo: Recebe os dados já validados pelo StoreTicketRequest e o usuário autenticado.
     * Meio: Persiste o novo ticket no PostgreSQL com status inicial 'pending' e despacha o Job para a fila.
     * Fim: Redireciona o cliente imediatamente com mensagem de sucesso, sem esperar a resposta da IA.
     */
    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $ticket = $request->user()->tickets()->create([
            'subject' => $request->validated('subject'),
            'description' => $request->validated('description'),
            'status' => 'open',
            'classification_status' => 'pending',
        ]);

        ClassifyTicketJob::dispatch($ticket);

        return redirect()
            ->back()
            ->with('status', 'Ticket aberto com sucesso! Nossa IA já está classificando seu chamado.');
    }
}
