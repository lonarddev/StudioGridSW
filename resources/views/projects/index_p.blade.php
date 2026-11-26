@extends('layouts.app')

@section('title', 'Projetos')

@section('content')

    <div class="page-heading">
        <div>
            <p class="eyebrow">PROJECT MANAGEMENT</p>

            <h1>Projetos</h1>

            <p class="subtitle">
                Consulta e acompanha os projetos associados aos teus clientes.
            </p>
        </div>

        @if (auth()->user()->role !== 'guest')
            <a href="{{ route('projects.create') }}" class="button">
                + Novo projeto
            </a>
        @endif
    </div>


    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif


    <section class="panel">

        @if ($projects->count() > 0)

            <div class="table-container">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Imagem</th>
                            <th>Projeto</th>
                            <th>Cliente</th>
                            <th>Data de entrega</th>
                            <th>Estado</th>
                            <th>Operações</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($projects as $project)
                            <tr>

                                <td>
                                    @if ($project->image)
                                        <img src="{{ asset('storage/' . $project->image) }}"
                                            alt="Imagem do projeto {{ $project->name }}" class="project-thumbnail">
                                    @else
                                        <div class="project-thumbnail-placeholder">
                                            —
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('projects.show', $project) }}">
                                        {{ $project->name }}
                                    </a>
                                </td>

                                <td>
                                    {{ $project->client->name }}
                                </td>

                                <td>
                                    {{ $project->due_date?->format('d/m/Y') ?? 'Não definida' }}
                                </td>

                                <td>

                                    <span class="status-badge status-{{ $project->status }}">

                                        @switch($project->status)
                                            @case('pending')
                                                Pendente
                                            @break

                                            @case('in_progress')
                                                Em desenvolvimento
                                            @break

                                            @case('in_review')
                                                Em revisão
                                            @break

                                            @case('completed')
                                                Concluído
                                            @break
                                        @endswitch

                                    </span>

                                </td>

                                <td class="table-actions">

                                    {{-- Disponível para todos os utilizadores --}}
                                    <a href="{{ route('projects.show', $project) }}" class="action-button action-view">
                                        Ver
                                    </a>

                                    {{-- Disponível para Admin e proprietário do projeto --}}
                                    @if (auth()->user()->role === 'admin' ||
                                            (auth()->user()->role === 'user' && (int) $project->user_id === (int) auth()->id()))
                                        <a href="{{ route('projects.edit', $project) }}" class="action-button action-edit">
                                            Editar
                                        </a>

                                        <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                            onsubmit="return confirm('Tens a certeza de que pretendes eliminar este projeto?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-button action-delete">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endif

                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

            {{ $projects->links() }}
        @else
            <div class="empty-state">

                <p>Ainda não existem projetos registados.</p>

                <p>
                    Começa por adicionar o teu primeiro projeto.
                </p>

            </div>

        @endif

    </section>

@endsection
