@extends('layouts.app')

@section('title', 'Cadastre-se — HelpDesk IA')

@section('auth')
    <div class="auth-page">
        <svg class="auth-page__cube" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M22 24L40 14L58 24V44L40 54L22 44V24Z" stroke="#dc2626" stroke-width="3"/>
            <path d="M22 44L40 54L58 44V84L40 94L22 84V44Z" stroke="#dc2626" stroke-width="3"/>
            <path d="M58 64L76 54L94 64V84L76 94L58 84V64Z" stroke="#dc2626" stroke-width="3"/>
            <path d="M76 34L94 24L112 34V54L94 64L76 54V34Z" stroke="#dc2626" stroke-width="3"/>
        </svg>

        <svg class="auth-page__wave" viewBox="0 0 600 280" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M0 40C120 160 280 240 600 280H0V40Z" fill="#dc2626"/>
            <path d="M0 110C150 205 320 250 560 280H0V110Z" fill="#991b1b" fill-opacity="0.7"/>
        </svg>

        <div class="auth-page__content">
            <h1 class="auth-page__brand">HelpDesk IA</h1>
            <hr class="auth-page__divider">
            <p class="auth-page__subtitle">Cadastre-se</p>

            @if ($errors->any())
                <div class="alert alert--error" style="text-align: left;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="card card--auth">
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Nome</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Seu nome completo" required autofocus>
                    </div>
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="seu@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Senha</label>
                        <input id="password" type="password" name="password" placeholder="Mínimo 8 caracteres" required>
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Confirme sua senha</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Repita sua senha" required>
                    </div>
                    <div style="text-align: center; margin-top: 1.4rem;">
                        <button type="submit" class="btn btn--primary" style="min-width: 170px;">Registrar</button>
                    </div>
                </form>
            </div>

            <p class="auth-link">
                Já possui conta? <a href="{{ route('login') }}">entrar</a>
            </p>
        </div>
    </div>
@endsection
