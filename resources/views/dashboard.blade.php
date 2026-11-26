@extends('layouts.app')

@section('title', 'Visão geral')

@section('content')

    <div class="page-heading" id="overview">

        <div>
            <p class="eyebrow">WORKSPACE OVERVIEW</p>

            <h1>O teu espaço criativo.</h1>

            <p class="subtitle">
                Organiza os teus clientes, acompanha projetos
                e mantém o teu trabalho sob controlo.
            </p>
        </div>

        @if (auth()->user()->role !== 'guest')
            <a href="{{ route('projects.create') }}" class="button">
                + Novo projeto
            </a>
        @endif

    </div>


    <div class="stats-grid">

        <div class="stat-card" id="clients">
            <p class="stat-label">Total de clientes</p>
            <p class="stat-number">{{ $totalClients }}</p>
        </div>

        <div class="stat-card">
            <p class="stat-label">Projetos ativos</p>
            <p class="stat-number">{{ $activeProjects }}</p>
        </div>

        <div class="stat-card">
            <p class="stat-label">Projetos concluídos</p>
            <p class="stat-number">{{ $completedProjects }}</p>
        </div>

    </div>


    <div class="content-grid">

        <section class="panel" id="projects">

            <p class="eyebrow">PROJECT MANAGEMENT</p>

            <h2>Projetos recentes</h2>

            <p class="subtitle">
                Acompanhe os trabalhos em desenvolvimento.
            </p>

            @forelse ($recentProjects as $project)
                <a href="{{ route('projects.show', $project) }}" class="quick-link">

                    {{ $project->name }}

                    — {{ $project->client->name }}

                </a>

            @empty

                <div class="empty-state">
                    <p>Ainda não existem projetos registados.</p>
                    <p>Os seus projetos aparecerão aqui.</p>
                </div>
            @endforelse

        </section>


        <section class="panel">

            <p class="eyebrow">QUICK ACCESS</p>

            <h2>Acesso rápido</h2>

            <a href="{{ route('clients.index') }}" class="quick-link">
                Consultar clientes →
            </a>

            <a href="{{ route('projects.index') }}" class="quick-link">
                Consultar projetos →
            </a>

        </section>

    </div>

@endsection
