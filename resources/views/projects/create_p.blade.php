
@extends('layouts.app')

@section('title', 'Novo projeto')

@section('content')

    <div class="page-heading">

        <div>
            <p class="eyebrow">PROJECT MANAGEMENT</p>

            <h1>Novo projeto</h1>

            <p class="subtitle">
                Regista um novo projeto e associa-o a um dos teus clientes.
            </p>
        </div>

    </div>

    @include('projects._formp')

@endsection
