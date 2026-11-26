<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudioGrid | @yield('title', 'Dashboard')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f5f9;
            color: #202438;
        }

        .topbar {
            background: #171b2e;
            color: white;
            padding: 18px 5%;
        }

        .topbar-inner {
            max-width: 1200px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 19px;
        }

        .brand-mark {
            background: #8580ed;
            padding: 10px;
            border-radius: 10px;
        }

        .brand small {
            display: block;
            font-size: 9px;
            color: #a9aec2;
            letter-spacing: 1.5px;
            margin-top: 4px;
        }

        .main-nav {
            display: flex;
            gap: 25px;
        }

        .main-nav a {
            color: #b9bed0;
            text-decoration: none;
            font-size: 14px;
        }

        .main-nav a:hover,
        .main-nav a.active {
            color: white;
        }


        /* Botões de autenticação no navbar */

        .main-nav.auth-nav {
            align-items: center;
            gap: 12px;
        }

        .main-nav .nav-auth-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 15px;
            border: 1px solid #555b70;
            border-radius: 8px;
            color: #f2f3f6;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: background-color 0.2s ease,
                color 0.2s ease,
                border-color 0.2s ease;
        }

        /* Botão Iniciar sessão */

        .main-nav .nav-auth-button:hover {
            background: #625dc5;
            color: white;
            border-color: #8580ed;
        }

        /* Botão Criar conta */

        .main-nav .nav-auth-button-primary {
            background: #7772dc;
            border-color: #7772dc;
            color: white;
        }

        .main-nav .nav-auth-button-primary:hover {
            background: #625dc5;
            border-color: #625dc5;
            color: white;
        }

        .workspace {
            color: #c6c9d6;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .workspace form {
            margin: 0;
        }

        .logout-button {
            background: transparent;
            color: #b9bed0;
            border: 1px solid #555b70;
            padding: 8px 12px;
            border-radius: 7px;
            font-size: 12px;
            cursor: pointer;
            font-family: inherit;
        }

        .logout-button:hover {
            color: white;
            border-color: white;
        }

        .container {
            max-width: 1200px;
            margin: 45px auto;
            padding: 0 24px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .eyebrow {
            color: #8580ed;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777d90;
            font-size: 14px;
            line-height: 1.6;
        }

        .button {
            display: inline-block;
            background: #7772dc;
            color: white;
            padding: 12px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card,
        .panel {
            background: white;
            padding: 24px;
            border-radius: 13px;
            border: 1px solid #e8e9f0;
        }

        .stat-label {
            color: #858a9b;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .panel h2 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .empty-state {
            padding: 35px 10px;
            text-align: center;
            color: #858a9b;
            font-size: 13px;
            line-height: 1.7;
        }

        .quick-link {
            display: block;
            padding: 15px 0;
            color: #555b70;
            text-decoration: none;
            border-bottom: 1px solid #ececf2;
            font-size: 14px;
        }

        .quick-link:last-child {
            border-bottom: none;
        }

        footer {
            max-width: 1200px;
            margin: 50px auto 25px;
            padding: 0 24px;
            color: #999eac;
            font-size: 12px;
        }

        @media (max-width: 750px) {
            .topbar-inner {
                flex-wrap: wrap;
            }

            .stats-grid,
            .content-grid {
                grid-template-columns: 1fr;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }


        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        /* Estilização dos campos dos formulários */

        .form-group input:not([type="file"]),
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e2eb;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            background: #ffffff;
            color: #202438;
        }

        .form-group textarea {
            resize: vertical;
            line-height: 1.6;
        }

        .form-group select {
            cursor: pointer;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #8580ed;
            box-shadow: 0 0 0 3px rgba(133, 128, 237, 0.12);
        }

        .form-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        /* Seletor de ficheiros */

        .form-group input[type="file"] {
            width: 100%;
            padding: 10px;
            background: #ffffff;
            border: 1px solid #e0e2eb;
            border-radius: 8px;
            cursor: pointer;
        }

        .file-input::file-selector-button {
            background: #7772dc;
            color: white;
            border: none;
            padding: 10px 15px;
            margin-right: 12px;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
            font-family: inherit;
        }

        .file-input::file-selector-button:hover {
            background: #625dc5;
        }

        /* Informação da imagem atual */

        .form-help {
            display: block;
            color: #858a9b;
            font-size: 12px;
            margin-top: 8px;
        }

        .current-image {
            margin-top: 18px;
        }

        .current-image p {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .current-client-logo {
            width: 90px;
            height: 90px;
            object-fit: contain;
            padding: 5px;
            border: 1px solid #e8e9f0;
            border-radius: 9px;
        }

        .button-secondary {
            display: inline-block;
            padding: 12px 18px;
            border: 1px solid #dfe0e8;
            border-radius: 9px;
            color: #555b70;
            text-decoration: none;
            font-size: 13px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .data-table th,
        .data-table td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #ececf2;
            font-size: 13px;
        }

        .projects-count-column {
            text-align: center !important;
        }

        .data-table th {
            color: #858a9b;
        }

        .data-table a {
            color: #7772dc;
            text-decoration: none;
        }

        .table-actions form {
            display: inline;
        }

        .alert-success {
            background: #e5f5ec;
            color: #237344;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-message {
            display: block;
            color: #d9535d;
            font-size: 12px;
            margin-top: 5px;
        }

        @media (max-width: 750px) {
            .table-container {
                overflow-x: auto;
            }

            .data-table {
                min-width: 650px;
            }
        }


        /* Tabela de projetos associados ao cliente */

        .project-list-panel {
            margin-top: 25px;
            padding: 25px;
        }

        .project-list-panel h2 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 20px;
        }

        /* Espaçamento da tabela */

        .project-list-table {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }

        .project-list-table th {
            padding: 16px 18px;
            text-align: left;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .project-list-table td {
            padding: 18px;
            line-height: 1.6;
            vertical-align: middle;
        }

        /* Separação entre as linhas */

        .project-list-table tbody tr {
            border-top: 1px solid #eeeeF4;
        }

        /* Mensagem quando não existem projetos */

        .project-list-table td[colspan="4"] {
            padding: 25px;
            text-align: center;
            color: #858a9b;
        }


        /* Logótipos dos clientes */

        .client-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 9px;
            border: 1px solid #e8e9f0;
            padding: 3px;
            display: block;
        }

        .client-logo-placeholder {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f0f7;
            color: #999eac;
            border-radius: 9px;
            font-size: 14px;
        }


        /* Imagens dos projetos */

        .project-thumbnail {
            width: 64px;
            height: 64px;
            object-fit: contain;
            border: 1px solid #e8e9f0;
            border-radius: 10px;
            padding: 3px;
            display: block;
        }

        .project-thumbnail-placeholder {
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f0f7;
            color: #999eac;
            border-radius: 10px;
        }


        /* Imagem principal do projeto */

        .project-image-panel {
            margin-top: 20px;
        }

        .project-image-container {
            width: 100%;
            min-height: 260px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4f5f9;
            border-radius: 12px;
            padding: 20px;
            margin-top: 15px;
        }

        .project-main-image {
            max-width: 100%;
            max-height: 520px;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .project-image-placeholder {
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999eac;
            font-size: 14px;
        }

        /* Descrição do projeto */

        .project-description-panel {
            margin-top: 20px;
        }

        .project-description {
            color: #777d90;
            font-size: 14px;
            line-height: 1.8;
            margin-top: 15px;
            overflow-wrap: anywhere;
        }


        /* Estados dos projetos */

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-pending {
            background: #fff4dd;
            color: #946200;
        }

        .status-in_progress {
            background: #edf5ff;
            color: #2863a6;
        }

        .status-in_review {
            background: #f0edff;
            color: #6355a6;
        }

        .status-completed {
            background: #e5f5ec;
            color: #237344;
        }


        /* Botões das operações */

        .table-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .table-actions form {
            display: inline;
            margin: 0;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            white-space: nowrap;
            font-family: inherit;
        }

        .data-table a.action-button {
            text-decoration: none;
        }

        .action-view {
            background: #eef0ff;
            color: #5e59bd !important;
            border-color: #dfe1ff;
        }

        .action-edit {
            background: #edf5ff;
            color: #2863a6 !important;
            border-color: #dcecff;
        }

        /* Botão Eliminar */

        .table-actions button.action-delete {
            background-color: #fff0f0;
            color: #c33f4a;
            border: 1px solid #f5dada;
            opacity: 1;
        }

        /* Transições dos botões */

        .button,
        .button-secondary,
        .action-button,
        .file-input::file-selector-button {
            transition: background-color 0.2s ease,
                color 0.2s ease,
                border-color 0.2s ease,
                transform 0.2s ease;
        }

        /* Botões principais */

        .button:hover {
            background: #625dc5;
        }

        /* Botões secundários */

        .button-secondary:hover {
            background: #f0f0f7;
            border-color: #c9cbd9;
            color: #34394d;
        }

        /* Botões das operações */

        .action-view:hover {
            background: #dedfff;
            border-color: #c7caff;
        }

        .action-edit:hover {
            background: #dcecff;
            border-color: #bddbff;
        }

        .table-actions button.action-delete:hover {
            background-color: #ffe0e0;
            color: #a92e39;
            border-color: #efc3c3;
            opacity: 1;
        }

        /* Pequeno destaque ao passar o rato */

        .button:hover,
        .button-secondary:hover,
        .action-button:hover {
            transform: translateY(-1px);
        }


        /* Perfil do cliente */

        .client-profile-grid {
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .client-logo-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 18px;
            min-height: 280px;
        }

        .client-logo-card h2 {
            font-size: 17px;
        }

        .client-profile-logo {
            width: 160px;
            height: 160px;
            object-fit: contain;
            padding: 10px;
            background: white;
            border: 1px solid #e8e9f0;
            border-radius: 14px;
        }

        .client-profile-placeholder {
            width: 160px;
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f0f7;
            border-radius: 14px;
            color: #999eac;
            font-size: 13px;
        }

        .client-details-card h2 {
            margin-top: 12px;
        }

        .client-details-list {
            margin-top: 20px;
        }

        .detail-item {
            display: grid;
            grid-template-columns: 160px minmax(0, 1fr);
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #ececf2;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #858a9b;
            font-size: 13px;
        }

        .detail-value {
            color: #202438;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .profile-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* Adaptação para ecrãs pequenos */

        @media (max-width: 750px) {
            .client-profile-grid {
                grid-template-columns: 1fr;
            }

            .client-logo-card {
                min-height: auto;
            }

            .detail-item {
                grid-template-columns: 1fr;
                gap: 6px;
            }
        }

        /* Páginas de autenticação */

        .auth-page {
            max-width: 480px;
            margin: 40px auto;
        }

        .auth-panel {
            padding: 30px;
        }

        .auth-panel h1 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
            margin-top: 25px;
        }

        .auth-form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .auth-form-group label {
            font-size: 13px;
            font-weight: 600;
        }

        .auth-input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border: 1px solid #e5e5ec;
            border-radius: 7px;
            font-size: 14px;
            font-family: inherit;
            background: #ffffff;
            color: #202438;
        }

        .auth-input:focus {
            outline: none;
            border-color: #8580ed;
        }

        .auth-remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }

        .auth-error {
            color: #dc2626;
            font-size: 12px;
        }

        .auth-switch {
            margin-top: 22px;
            text-align: center;
            font-size: 13px;
        }

        .auth-switch a {
            color: #8580ed;
            font-weight: 600;
        }

        /* Páginas de erro 403 e 404 */

        .error-page {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 50px 20px;
        }

        .error-image {
            width: 100%;
            max-width: 750px;
            height: auto;
            margin-bottom: 25px;
        }

        .error-page h1 {
            margin-bottom: 12px;
        }

        .error-page p {
            color: #858a9b;
            margin-bottom: 25px;
        }
    </style>
</head>

<body>

    <header class="topbar">
        <div class="topbar-inner">

            @auth

                <a href="{{ route('dashboard') }}" class="brand">
                    <span class="brand-mark">SG</span>

                    <span>
                        StudioGrid
                        <small>CREATIVE WORKSPACE</small>
                    </span>
                </a>

                <nav class="main-nav">

                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Início
                    </a>

                    <a href="{{ route('clients.index') }}" class="{{ request()->routeIs('clients.*') ? 'active' : '' }}">
                        Clientes
                    </a>

                    <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
                        Projetos
                    </a>

                </nav>

                <div class="workspace">
                    <span>Olá, {{ auth()->user()->name }}</span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="logout-button">
                            Terminar sessão
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="brand">
                    <span class="brand-mark">SG</span>

                    <span>
                        StudioGrid
                        <small>CREATIVE WORKSPACE</small>
                    </span>
                </a>

                <nav class="main-nav auth-nav">

                    <a href="{{ route('login') }}" class="nav-auth-button">
                        Iniciar sessão
                    </a>

                    <a href="{{ route('register') }}" class="nav-auth-button nav-auth-button-primary">
                        Criar conta
                    </a>

                </nav>

            @endauth

        </div>
    </header>

    <main class="container">

        @if (session('success'))
            <div class="alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    <footer>
        StudioGrid © {{ date('Y') }} — Creative & Digital Work Management
    </footer>

</body>

</html>
