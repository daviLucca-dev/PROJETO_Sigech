<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIGECH — Retirar Chave</title>

    <link rel="icon" type="image/png" href="{{ asset('keyIcon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite([
    'resources/css/FuncionarioHome.css',
    'resources/css/RetirarChave.css'
    ])
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div>
            <div class="logo">
                <img src="{{ asset('SIGECHlogo.png') }}" alt="SIGECH">
            </div>

            <nav class="navigation">

                <a href="{{ route('funcionario.home') }}" class="nav-item">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M3 10.5L12 3L21 10.5"></path>
                            <path d="M5 9.5V21H19V9.5"></path>
                            <path d="M9 21V14H15V21"></path>
                        </svg>
                    </span>
                    <span>Início</span>
                </a>

                <a href="{{ route('retirar.chave') }}" class="nav-item active">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="8" cy="15" r="4"></circle>
                            <path d="M11 12L19 4"></path>
                            <path d="M16 7L19 10"></path>
                        </svg>
                    </span>
                    <span>Retirar Chave</span>
                </a>

                <a href="{{ route('devolver.chave') }}" class="nav-item">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M4 12A8 8 0 1 0 12 4"></path>
                            <path d="M4 4V10H10"></path>
                        </svg>
                    </span>
                    <span>Devolver Chave</span>
                </a>

                <a href="{{ route('minhas.movimentacoes') }}" class="nav-item">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M4 6H20"></path>
                            <path d="M4 12H20"></path>
                            <path d="M4 18H20"></path>
                        </svg>
                    </span>
                    <span>Minhas Movimentações</span>
                </a>

                <a href="{{ route('historico') }}" class="nav-item">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 7V12L15 14"></path>
                        </svg>
                    </span>
                    <span>Histórico</span>
                </a>

                <a href="{{ route('perfil') }}" class="nav-item">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 21C4 16.6 7.6 14 12 14C16.4 14 20 16.6 20 21"></path>
                        </svg>
                    </span>
                    <span>Perfil</span>
                </a>

                <a href="{{ route('ajuda') }}" class="nav-item">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 11V16"></path>
                            <circle cx="12" cy="8" r="0.7"></circle>
                        </svg>
                    </span>
                    <span>Ajuda</span>
                </a>

            </nav>
        </div>

        <div class="sidebar-bottom">

            <div class="user-profile">
                <div class="user-avatar">{{ $iniciais }}</div>

                <div>
                    <strong>{{ $funcionario->nome ?? $usuario->nome }}</strong>
                    <span>{{ $funcionario->funcao ?? 'Funcionário' }}</span>
                </div>
            </div>

            <div class="working-status">
                <span class="status-dot"></span>

                <div>
                    <small>Sistema disponível</small>
                    <strong>07h00 — 18h50</strong>
                </div>
            </div>

            <button class="logout-button" id="logoutButton">
                Sair do sistema
            </button>

        </div>

    </aside>

    <!-- ÁREA PRINCIPAL -->

    <main class="main-content">

        <header class="topbar">

            <div class="mobile-menu" id="mobileMenu">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="page-title">
                <h1>RETIRAR CHAVE</h1>
            </div>

            <div class="system-status">
                <span class="online-dot"></span>
                <strong id="currentTime">00:00</strong>
                <span class="separator">•</span>
                <span>Expediente</span>
                <strong>07:00–18:50</strong>
            </div>

        </header>

        <!-- CONTEÚDO -->

        <section class="content">

            {{-- MENSAGEM DE SUCESSO --}}
            @if (session('sucesso'))
                <div class="feedback-message success">
                    {{ session('sucesso') }}
                </div>
            @endif

            {{-- MENSAGEM DE ERRO --}}
            @if (session('erro'))
                <div class="feedback-message error">
                    {{ session('erro') }}
                </div>
            @endif

            {{-- ERROS DE VALIDAÇÃO --}}
            @if ($errors->any())
                <div class="feedback-message error">
                    {{ $errors->first() }}
                </div>
            @endif




            <!-- LISTAGEM DE CHAVES -->

            <section class="keys-section">

                <div class="section-heading">
                    <div>
                        <h3>CHAVES DISPONÍVEIS</h3>
                        <p>Confira o ambiente antes de selecionar uma chave.</p>
                    </div>
                </div>

                @if ($chavesDisponiveis->isEmpty())

                    <div class="empty-state">
                        <h3>Nenhuma chave disponível</h3>
                        <p>
                            No momento, todas as chaves estão em uso ou indisponíveis.
                        </p>
                    </div>

                @else

                    <div class="keys-grid">

                        @foreach ($chavesDisponiveis as $chave)

                            <article class="key-card">

                                <div class="key-card-top">
                                    <div class="key-symbol">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <circle cx="8" cy="15" r="4"></circle>
                                            <path d="M11 12L19 4"></path>
                                            <path d="M16 7L19 10"></path>
                                        </svg>
                                    </div>

                                    <span class="key-status">
                                        Disponível
                                    </span>
                                </div>

                                <div class="key-information">

                                    <span class="key-label">CÓDIGO DA CHAVE</span>

                                    <h3>{{ $chave->codigo }}</h3>

                                    <div class="environment-information">

                                        <span>AMBIENTE</span>

                                        <strong>
                                            {{ $chave->ambiente->nome ?? 'Ambiente não identificado' }}
                                        </strong>

                                        <small>
                                            {{ $chave->ambiente->bloco ?? 'Bloco não informado' }}
                                        </small>

                                    </div>

                                </div>

                                <button
                                    type="button"
                                    class="select-key-button"
                                    data-key-id="{{ $chave->id }}"
                                    data-key-code="{{ $chave->codigo }}"
                                >
                                    Selecionar chave
                                </button>

                            </article>

                        @endforeach

                    </div>

                @endif

            </section>

        </section>

    </main>

</div>


<!-- MODAL DE CONFIRMAÇÃO -->

<div class="modal-overlay" id="keyModal">

    <div class="modal">

        <button class="modal-close" id="closeModal" type="button">
            &times;
        </button>

        <span class="eyebrow">CONFIRMAÇÃO</span>

        <h2>Confirmar retirada</h2>

        <p>
            Você deseja retirar a seguinte chave?
        </p>

        <strong class="selected-key-code" id="selectedKeyCode">---</strong>

        <p class="modal-warning">
            Ao confirmar, a chave será vinculada ao seu usuário e a movimentação será registrada.
        </p>

        <form
            method="POST"
            action="{{ route('retirar.chave.confirmar') }}"
        >

            @csrf

            <input
                type="hidden"
                name="id_chave"
                id="selectedKeyId"
            >

            <button type="submit" class="modal-confirm">
                Confirmar retirada
            </button>

        </form>

    </div>

</div>


@vite('resources/js/RetirarChave.js')

</body>
</html>
