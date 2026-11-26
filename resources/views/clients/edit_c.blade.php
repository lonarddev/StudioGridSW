
@extends('layouts.app')

@section('title', 'Editar cliente')

@section('content')

    <div class="page-heading">
        <div>
            <p class="eyebrow">CLIENT MANAGEMENT</p>
            <h1>Editar cliente</h1>
            <p class="subtitle">
                Atualiza as informações deste cliente.
            </p>
        </div>
    </div>

    @include('clients._formc')

@endsection
