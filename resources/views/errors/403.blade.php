@extends('layouts.app')

@section('title', 'Acesso negado')

@section('content')

    <section class="error-page">

        <img src="{{ asset('errors/images/error403.jpg') }}" alt="Erro 403 - Acesso negado" class="error-image">

        <h1>Acesso negado</h1>

        <p>
            Não tens permissões para aceder a esta página.
        </p>

        <a href="{{ route('dashboard') }}" class="button">
            Voltar ao Dashboard
        </a>

    </section>

@endsection
