@extends('layouts.app')

@section('title', 'Painel Técnico — Help Desk IA')

@section('content')
    <div class="page-header">
        <h1>Painel Técnico</h1>
    </div>

    <form method="GET" action="{{ route('agent.tickets.index') }}" class="card filter-bar">
        <div class="form-group" style="margin: 0;">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Todos</option>
                <option value="open" @selected(request('status') === 'open')>Aberto</option>
                <option value="in_progress" @selected(request('status') === 'in_progress')>Em andamento</option>
                <option value="resolved" @selected(request('status') === 'resolved')>Resolvido</option>
                <option value="closed" @selected(request('status') === 'closed')>Fechado</option>
            </select>
        </div>

        <div class="form-group" style="margin: 0;">
            <label for="category">Categoria</label>
            <select id="category" name="category">
                <option value="">Todas</option>
                <option value="Financeiro" @selected(request('category') === 'Financeiro')>Financeiro</option>
                <option value="Técnico" @selected(request('category') === 'Técnico')>Técnico</option>
                <option value="Acesso" @selected(request('category') === 'Acesso')>Acesso</option>
                <option value="Dúvida Geral" @selected(request('category') === 'Dúvida Geral')>Dúvida Geral</option>
                <option value="Outros" @selected(request('category') === 'Outros')>Outros</option>
            </select>
        </div>

        <div class="form-group" style="margin: 0;">
            <label for="priority">Prioridade</label>
            <select id="priority" name="priority">
                <option value="">Todas</option>
                <option value="high" @selected(request('priority') === 'high')>Alta</option>
                <option value="medium" @selected(request('priority') === 'medium')>Média</option>
                <option value="low" @selected(request('priority') === 'low')>Baixa</option>
            </select>
        </div>

        <button type="submit" class="btn btn--primary">Filtrar</button>
    </form>

    <div class="ticket-list">
        @forelse ($tickets as $ticket)
            <article class="card ticket-item">
                <div>
                    <h2 class="ticket-item__title">
                        <a href="{{ route('agent.tickets.show', $ticket) }}">
                            #{{ $ticket->id }} — {{ $ticket->subject }}
                        </a>
                    </h2>
                    <p class="ticket-item__meta">
                        Cliente: {{ $ticket->customer->name }} · {{ $ticket->created_at->diffForHumans() }}
                    </p>
                </div>
                <div class="ticket-item__badges">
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
            </article>
        @empty
            <div class="card">Nenhum ticket encontrado com os filtros selecionados.</div>
        @endforelse
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $tickets->links() }}
    </div>
@endsection
