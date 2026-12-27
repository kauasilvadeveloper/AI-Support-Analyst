<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Técnico — {{ config('app.name') }}</title>
</head>
<body>
<main>
    <h1>Tickets</h1>

    @forelse ($tickets as $ticket)
        <article>
            <h2>
                <a href="{{ route('agent.tickets.show', $ticket) }}">
                    #{{ $ticket->id }} — {{ $ticket->subject }}
                </a>
            </h2>
            <p>
                Status: {{ $ticket->status }} |
                Categoria: {{ $ticket->category ?? 'Em análise' }} |
                Prioridade: {{ $ticket->priority ?? 'N/A' }}
            </p>
        </article>
    @empty
        <p>Nenhum ticket encontrado.</p>
    @endforelse

    {{ $tickets->links() }}
</main>
</body>
</html>
