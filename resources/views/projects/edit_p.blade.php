
@extends('layouts.app')

@section('title', 'Editar projeto')

@section('content')

    <div class="page-heading">

        <div>
            <p class="eyebrow">PROJECT MANAGEMENT</p>

            <h1>Editar projeto</h1>

            <p class="subtitle">
                Atualiza as informações e os detalhes deste projeto.
            </p>
        </div>

    </div>

    @include('projects._formp')

@endsection
