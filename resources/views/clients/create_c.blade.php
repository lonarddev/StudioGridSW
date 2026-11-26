
@extends('layouts.app')

@section('title', 'Novo cliente')

@section('content')

    <div class="page-heading">
        <div>
            <p class="eyebrow">CLIENT MANAGEMENT</p>
            <h1>Novo cliente</h1>
            <p class="subtitle">
                Regista um novo cliente no teu espaço de trabalho.
            </p>
        </div>
    </div>

    @include('clients._formc')

@endsection
