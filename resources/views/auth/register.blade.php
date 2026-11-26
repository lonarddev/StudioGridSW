@extends('layouts.app')

@section('title', 'Criar conta')

@section('content')

    <div class="auth-page">

        <section class="panel auth-panel">

            <p class="eyebrow">STUDIOGRID</p>

            <h1>Criar conta</h1>

            <p class="subtitle">
                Registe-se para começar a utilizar o StudioGrid.
            </p>

            <form action="{{ route('register.store') }}" method="POST" class="auth-form">

                @csrf

                <div class="auth-form-group">
                    <label for="name">Nome</label>

                    <input type="text" id="name" name="name" class="auth-input" value="{{ old('name') }}"
                        required>

                    @error('name')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-form-group">
                    <label for="email">Email</label>

                    <input type="email" id="email" name="email" class="auth-input" value="{{ old('email') }}"
                        required>

                    @error('email')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-form-group">
                    <label for="password">Palavra-passe</label>

                    <input type="password" id="password" name="password" class="auth-input" minlength="8"
                        autocomplete="new-password" required>

                    @error('password')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-form-group">
                    <label for="password_confirmation">Confirmar palavra-passe</label>

                    <input type="password" id="password_confirmation" name="password_confirmation" class="auth-input"
                        minlength="8" autocomplete="new-password" required>
                </div>

                <button type="submit" class="button">
                    Criar conta
                </button>

            </form>

            <p class="auth-switch">
                Já tem conta?
                <a href="{{ route('login') }}">Iniciar sessão</a>
            </p>

        </section>

    </div>

@endsection
