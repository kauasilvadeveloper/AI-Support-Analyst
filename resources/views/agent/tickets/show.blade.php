@extends('layouts.app')

@section('title', "Ticket #{$ticket->id} — Painel Técnico")

@section('content')
    <div class="page-header">
        <div>
            <h1>#{{ $ticket->id }} — {{ $ticket->subject }}</h1>
            <p style="margin: 0.25rem 0 0; color: #64748b; font-size: 0.9rem;">
                Aberto por <strong>{{ $ticket->customer->name }}</strong> ({{ $ticket->customer->email }})
            </p>
        </div>
        <a href="{{ route('agent.tickets.index') }}" class="btn btn--outline">Voltar</a>
    </div>

    <div class="card">
        <div class="ticket-item__badges" style="margin-bottom: 1rem;">
            @if ($ticket->classification_status === 'pending')
                <span class="badge badge--pending">Classificando...</span>
            @elseif ($ticket->classification_status === 'manual_review')
                <span class="badge badge--manual_review">Revisão manual</span>
            @else
                <span class="badge badge--neutral">{{ $ticket->category }}</span>
                <span class="badge badge--{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span>
            @endif
            <span class="badge badge--{{ $ticket->status }}">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</span>
        </div>
        <p style="margin: 0; white-space: pre-line;">{{ $ticket->description }}</p>
    </div>

    <div class="card">
        <h2 style="margin-top: 0; font-size: 1.15rem;">Histórico de respostas</h2>
        <div class="message-thread">
            @forelse ($ticket->messages as $message)
                <div class="message {{ $message->author->isAgent() ? 'message--agent' : '' }}">
                    <div class="message__header">
                        <strong>{{ $message->author->name }}</strong>
                        <span>{{ $message->created_at->format('d/m/Y H:i') }} {{ $message->is_sent_by_email ? '· Enviado por e-mail' : '' }}</span>
                    </div>
                    <p class="message__body">{{ $message->body }}</p>
                </div>
            @empty
                <p style="margin: 0; color: #64748b;">Nenhuma resposta enviada ainda.</p>
            @endforelse
        </div>

        <form action="{{ route('agent.tickets.reply', $ticket) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="body">Responder e enviar e-mail ao cliente</label>
                <textarea id="body" name="body" required placeholder="Digite a resposta técnica...">{{ old('body') }}</textarea>
            </div>
            <div class="form-group" style="max-width: 240px;">
                <label for="status">Atualizar status</label>
                <select id="status" name="status">
                    <option value="in_progress" @selected($ticket->status === 'in_progress')>Em andamento</option>
                    <option value="resolved" @selected($ticket->status === 'resolved')>Resolvido</option>
                    <option value="closed" @selected($ticket->status === 'closed')>Fechado</option>
                </select>
            </div>
            <button type="submit" class="btn btn--primary">Enviar resposta por e-mail</button>
        </form>
    </div>
@endsection
