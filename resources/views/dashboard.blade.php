@extends('layouts.app')

@section('title', 'Meus Tickets — HelpDesk IA')

@section('content')
    <div class="page-header">
        <div>
            <p class="page-header__eyebrow">Central de Atendimento</p>
            <h1>MEUS TICKETS: {{ $tickets->count() }}</h1>
        </div>
    </div>

    <section class="hero-panel">
        <div class="hero-panel__left">
            <div>
                <h2 class="hero-panel__title">Suporte triado por Inteligência Artificial</h2>
                <p class="hero-panel__text">
                    Abra um chamado ao lado. Nossa IA classifica categoria e prioridade em segundo plano para acelerar sua resposta.
                </p>
            </div>

            <div class="hero-panel__stats">
                <div class="hero-panel__stat">
                    <strong>{{ $tickets->where('status', 'open')->count() }}</strong>
                    <span>Abertos</span>
                </div>
                <div class="hero-panel__stat">
                    <strong>{{ $tickets->where('classification_status', 'pending')->count() }}</strong>
                    <span>Em análise</span>
                </div>
                <div class="hero-panel__stat">
                    <strong>{{ $tickets->where('status', 'resolved')->count() }}</strong>
                    <span>Resolvidos</span>
                </div>
            </div>
        </div>

        <div class="hero-panel__right">
{{--            <svg class="hero-panel__watermark" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">--}}
{{--                <path d="M22 24L40 14L58 24V44L40 54L22 44V24Z" stroke="#dc2626" stroke-width="3"/>--}}
{{--                <path d="M22 44L40 54L58 44V84L40 94L22 84V44Z" stroke="#dc2626" stroke-width="3"/>--}}
{{--                <path d="M58 64L76 54L94 64V84L76 94L58 84V64Z" stroke="#dc2626" stroke-width="3"/>--}}
{{--            </svg>--}}

            <h2 style="margin: 0 0 1rem; font-size: 1.1rem; color: #991b1b;">Abrir novo chamado</h2>
            <form action="{{ route('tickets.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="subject">Assunto</label>
                    <input id="subject" type="text" name="subject" value="{{ old('subject') }}" required maxlength="150" placeholder="Ex: Erro ao emitir fatura">
                </div>
                <div class="form-group">
                    <label for="description">Descrição do problema</label>
                    <textarea id="description" name="description" required placeholder="Descreva os detalhes para nossa IA classificar...">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn--primary" style="width: 100%;">Enviar Ticket</button>
            </form>
        </div>
    </section>

    <div class="card">
        <h2 style="margin: 0 0 1rem; font-size: 1.15rem; color: #991b1b;">Histórico de chamados</h2>
        <div class="ticket-list">
            @forelse ($tickets as $ticket)
                <article class="ticket-item">
                    <div>
                        <h3 class="ticket-item__title">#{{ $ticket->id }} — {{ $ticket->subject }}</h3>
                        <p class="ticket-item__meta">Aberto em {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="ticket-item__badges">
                        @if ($ticket->classification_status === 'pending')
                            <span class="badge badge--pending">Classificando...</span>
                        @elseif ($ticket->classification_status === 'manual_review')
                            <span class="badge badge--manual_review">Em triagem manual</span>
                        @else
                            <span class="badge badge--neutral">{{ $ticket->category }}</span>
                        @endif
                        <span class="badge badge--{{ $ticket->status }}">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</span>
                    </div>
                </article>
            @empty
                <p style="margin: 0; color: #737373;">Você ainda não abriu nenhum ticket.</p>
            @endforelse
        </div>
    </div>
@endsection
