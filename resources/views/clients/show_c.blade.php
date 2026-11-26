@extends('layouts.app')

@section('title', $client->name)

@section('content')

    <div class="page-heading">
        <div>
            <p class="eyebrow">CLIENT DETAILS</p>

            <h1>{{ $client->name }}</h1>

            <p class="subtitle">
                Informação e detalhes da empresa.
            </p>
        </div>

        <div class="profile-actions">

            <a href="{{ route('clients.index') }}" class="button-secondary">
                Voltar
            </a>

            @if (auth()->user()->role === 'admin' ||
                    (auth()->user()->role === 'user' && (int) $client->user_id === (int) auth()->id()))
                <a href="{{ route('clients.edit', $client) }}" class="button">
                    Editar cliente
                </a>
            @endif

        </div>

    </div> {{-- Fim do page-heading --}}


    <div class="client-profile-grid">

        <!-- Cartão do logótipo -->

        <section class="panel client-logo-card">

            <p class="eyebrow">COMPANY LOGO</p>

            @if ($client->logo)
                <img src="{{ asset('storage/' . $client->logo) }}" alt="Logótipo de {{ $client->name }}"
                    class="client-profile-logo">
            @else
                <div class="client-profile-placeholder">
                    Sem logótipo
                </div>
            @endif

            <h2>{{ $client->name }}</h2>

        </section>


        <!-- Cartão com os detalhes da empresa -->

        <section class="panel client-details-card">

            <p class="eyebrow">COMPANY INFORMATION</p>

            <h2>Informações da empresa</h2>

            <div class="client-details-list">

                <div class="detail-item">
                    <span class="detail-label">Nome da empresa</span>
                    <span class="detail-value">{{ $client->name }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">
                        {{ $client->email ?? 'Não indicado' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Telefone</span>
                    <span class="detail-value">
                        {{ $client->phone ?? 'Não indicado' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Área de atividade</span>
                    <span class="detail-value">
                        {{ $client->industry ?? 'Não indicada' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Data de registo</span>
                    <span class="detail-value">
                        {{ $client->created_at->format('d/m/Y') }}
                    </span>
                </div>

            </div>

        </section>

    </div>


    {{-- Projetos associados ao cliente --}}

    <section class="panel project-list-panel">

        <p class="eyebrow">GESTÃO DE PROJETOS</p>

        <h2>Projetos associados</h2>

        <table class="project-list-table">

            <thead>
                <tr>
                    <th>Projeto</th>
                    <th>Data de entrega</th>
                    <th>Estado</th>
                    <th>Operações</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($client->projects as $project)
                    <tr>

                        <td>{{ $project->name }}</td>

                        <td>
                            {{ $project->due_date?->format('d/m/Y') ?? 'Não definida' }}
                        </td>

                        <td>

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

                        </td>

                        <td>
                            <a href="{{ route('projects.show', $project) }}" class="action-button action-view">
                                Ver projeto
                            </a>
                        </td>

                    </tr>

                    @empty

                        <tr>
                            <td colspan="4">
                                Este cliente ainda não tem projetos associados.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </section>


    @endsection
