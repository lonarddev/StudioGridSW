@extends('layouts.app')

@section('title', $project->name)

@section('content')

    <div class="page-heading">

        <div>
            <p class="eyebrow">DETALHES DO PROJETO</p>

            <h1>{{ $project->name }}</h1>

            <p class="subtitle">
                Informação e detalhes do projeto.
            </p>
        </div>

        <div class="profile-actions">

            <a href="{{ route('projects.index') }}" class="button-secondary">
                Voltar
            </a>

            @if (auth()->user()->role === 'admin' ||
                    (auth()->user()->role === 'user' && (int) $project->user_id === (int) auth()->id()))
                <a href="{{ route('projects.edit', $project) }}" class="button">
                    Editar projeto
                </a>
            @endif

        </div>

    </div>


    <!-- Informações gerais do projeto -->

    <section class="panel client-details-card">

        <p class="eyebrow">DADOS GERAIS DO PROJETO</p>

        <div class="client-details-list">

            <div class="detail-item">

                <span class="detail-label">Nome do projeto</span>

                <span class="detail-value">
                    {{ $project->name }}
                </span>

            </div>


            <div class="detail-item">

                <span class="detail-label">Cliente associado</span>

                <span class="detail-value">
                    <a href="{{ route('clients.show', $project->client) }}">
                        {{ $project->client->name }}
                    </a>
                </span>

            </div>


            <div class="detail-item">

                <span class="detail-label">Data de entrega</span>

                <span class="detail-value">
                    {{ $project->due_date?->format('d/m/Y') ?? 'Não definida' }}
                </span>

            </div>


            <div class="detail-item">

                <span class="detail-label">Estado</span>

                <span class="detail-value">

                    @switch($project->status)
                        @case('pending')
                            <span class="status-badge status-pending">
                                Pendente
                            </span>
                        @break

                        @case('in_progress')
                            <span class="status-badge status-in_progress">
                                Em desenvolvimento
                            </span>
                        @break

                        @case('in_review')
                            <span class="status-badge status-in_review">
                                Em revisão
                            </span>
                        @break

                        @case('completed')
                            <span class="status-badge status-completed">
                                Concluído
                            </span>
                        @break
                    @endswitch

                </span>

            </div>


            <div class="detail-item">

                <span class="detail-label">Data de registo</span>

                <span class="detail-value">
                    {{ $project->created_at->format('d/m/Y') }}
                </span>

            </div>

        </div>

    </section>


    <!-- Descrição do projeto -->

    <section class="panel project-description-panel">

        <p class="eyebrow">Descrição do projeto</p>

        <p class="project-description">
            {{ $project->description ?? 'Ainda não existe uma descrição registada para este projeto.' }}
        </p>

    </section>


    <!-- Imagem principal do projeto -->

    <section class="panel project-image-panel">

        <p class="eyebrow">Imagem principal do projeto</p>

        <div class="project-image-container">

            @if ($project->image)
                <img src="{{ asset('storage/' . $project->image) }}" alt="Imagem do projeto {{ $project->name }}"
                    class="project-main-image">
            @else
                <div class="project-image-placeholder">
                    Ainda não existe uma imagem registada para este projeto.
                </div>
            @endif

        </div>

    </section>

@endsection
