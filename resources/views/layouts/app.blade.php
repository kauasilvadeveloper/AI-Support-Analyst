<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:ital,wght@0,600;0,700;1,700&display=swap" rel="stylesheet">
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
@auth
    <header class="navbar">
        <div class="container navbar__inner">
            <a href="{{ auth()->user()->isAgent() ? route('agent.tickets.index') : route('dashboard') }}" class="navbar__brand">
                HelpDesk IA
            </a>
            <nav class="navbar__nav">
                <span class="navbar__user">{{ auth()->user()->name }}</span>
                <a href="{{ auth()->user()->isAgent() ? route('agent.tickets.index') : route('dashboard') }}" class="navbar__link">
                    Home
                </a>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="navbar__link">← Sair</button>
                </form>
            </nav>
        </div>
    </header>
@endauth

@hasSection('auth')
    @yield('auth')
@else
    <main class="container main-footer-space">
        @if (session('status'))
            <div class="alert alert--success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert--error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>
@endif
</body>
</html>
