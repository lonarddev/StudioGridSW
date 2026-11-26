@extends('layouts.app')

@section('title', 'Clientes')

@section('content')

    <div class="page-heading">
        <div>
            <p class="eyebrow">CLIENT MANAGEMENT</p>
            <h1>Clientes</h1>
            <p class="subtitle">
                Consulta e organiza os clientes do StudioGrid.
            </p>
        </div>

        @if (auth()->user()->role !== 'guest')
            <a href="{{ route('clients.create') }}" class="button">
                + Novo cliente
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <section class="panel">

        @if ($clients->count() > 0)

            <div class="table-container">
                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>Cliente</th>
                            <th>Email</th>
                            <th>Área</th>
                            <th class="projects-count-column">N.º de projetos</th>
                            <th>Operações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($clients as $client)
                            <tr>
                                <td>
                                    @if ($client->logo)
                                        <img src="{{ asset('storage/' . $client->logo) }}"
                                            alt="Logótipo de {{ $client->name }}" class="client-logo">
                                    @else
                                        <div class="client-logo-placeholder">
                                            —
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('clients.show', $client) }}">
                                        {{ $client->name }}
                                    </a>
                                </td>

                                <td>
                                    {{ $client->email ?? '—' }}
                                </td>

                                <td>
                                    {{ $client->industry ?? '—' }}
                                </td>

                                <td class="projects-count-column">
                                    {{ $client->projects_count }}
                                </td>

                                <td class="table-actions">

                                    {{-- Disponível para todos os utilizadores --}}
                                    <a href="{{ route('clients.show', $client) }}" class="action-button action-view">
                                        Ver
                                    </a>

                                    {{-- Disponível para Admin e User --}}
                                    @if (auth()->user()->role === 'admin' ||
                                            (auth()->user()->role === 'user' && (int) $client->user_id === (int) auth()->id()))
                                        <a href="{{ route('clients.edit', $client) }}" class="action-button action-edit">
                                            Editar
                                        </a>
                                    @endif

                                    {{-- Disponível apenas para Admin --}}
                                    @if (auth()->user()->role === 'admin')
                                        <form action="{{ route('clients.destroy', $client) }}" method="POST"
                                            onsubmit="return confirm('Tens a certeza de que pretendes eliminar este cliente?')">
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

            {{ $clients->links() }}
        @else
            <div class="empty-state">
                <p>Ainda não existem clientes registados.</p>
                <p>Começa por adicionar o teu primeiro cliente.</p>
            </div>

        @endif

    </section>

@endsection
