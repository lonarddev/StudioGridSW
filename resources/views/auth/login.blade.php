@extends('layouts.app')

@section('title', 'Iniciar sessão')

@section('content')

    <div class="auth-page">

        <section class="panel auth-panel">

            <p class="eyebrow">STUDIOGRID</p>

            <h1>Iniciar sessão</h1>

            <p class="subtitle">
                Entre na sua conta para continuar.
            </p>

            <form action="{{ route('login.store') }}" method="POST" class="auth-form">

                @csrf

                <div class="auth-form-group">
                    <label for="email">Email</label>

                    <input type="email" id="email" name="email" class="auth-input" value="{{ old('email') }}"
                        autocomplete="email" required autofocus>

                    @error('email')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-form-group">
                    <label for="password">Palavra-passe</label>

                    <input type="password" id="password" name="password" class="auth-input" autocomplete="current-password"
                        required>

                    @error('password')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <label class="auth-remember">
                    <input type="checkbox" name="remember" value="1">
                    Manter sessão iniciada
                </label>

                <button type="submit" class="button">
                    Entrar
                </button>

            </form>

            <p class="auth-switch">
                Ainda não tem conta?
                <a href="{{ route('register') }}">Criar conta</a>
            </p>

        </section>

    </div>

@endsection
