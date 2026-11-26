@extends('layouts.app')

@section('title', 'Página não encontrada')

@section('content')

    <section class="error-page">

        <img src="{{ asset('errors/images/error404.jpg') }}" alt="Erro 404 - Página não encontrada" class="error-image">

        <h1>Ops! parece que o caminho foi cortado </h1>

        <p>
            A página que procuras não existe ou foi removida.
        </p>

        <a href="{{ route('dashboard') }}" class="button">
            Voltar ao Dashboard
        </a>

    </section>

@endsection
