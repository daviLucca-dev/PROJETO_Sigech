
<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        SIGECH — Início
    </title>

    <link
        rel="icon"
        type="image/png"
        href="{{ asset('keyIcon.png') }}"
    >

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    @vite('resources/css/FuncionarioHome.css')

</head>

<body>

<div class="app">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div>

            <!-- LOGO -->

            <div class="logo">

                <img
                    src="{{ asset('SIGECHlogo.png') }}"
                    alt="SIGECH"
                >

            </div>

            <!-- MENU -->

            <nav class="navigation">

                <!-- INÍCIO -->

                <a
                    href="#"
                    class="nav-item active"
                >

                    <span class="nav-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                        >

                            <path d="M3 10.5L12 3L21 10.5"></path>
                            <path d="M5 9.5V21H19V9.5"></path>
                            <path d="M9 21V14H15V21"></path>

                        </svg>

                    </span>

                    <span>Início</span>

                </a>

                <!-- RETIRAR CHAVE -->

                <a
                    href="{{ route('retirar.chave') }}"
                    class="nav-item"
                >

                    <span class="nav-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                        >

                            <circle
                                cx="8"
                                cy="15"
                                r="4"
                            ></circle>

                            <path d="M11 12L19 4"></path>
                            <path d="M16 7L19 10"></path>

                        </svg>

                    </span>

                    <span>Retirar Chave</span>

                </a>

                <!-- DEVOLVER CHAVE -->

                <a
                    href="{{ route('devolver.chave') }}"
                    class="nav-item"
                >

                    <span class="nav-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                        >

                            <path d="M4 12A8 8 0 1 0 12 4"></path>
                            <path d="M4 4V10H10"></path>

                        </svg>

                    </span>

                    <span>Devolver Chave</span>

                </a>

                <!-- MINHAS MOVIMENTAÇÕES -->

                <a
                    href="{{ route('minhas.movimentacoes') }}"
                    class="nav-item"
                >

                    <span class="nav-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                        >

                            <path d="M4 6H20"></path>
                            <path d="M4 12H20"></path>
                            <path d="M4 18H20"></path>

                        </svg>

                    </span>

                    <span>Minhas Movimentações</span>

                </a>

                <!-- HISTÓRICO -->

                <a
                    href="{{ route('historico') }}"
                    class="nav-item"
                >

                    <span class="nav-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                        >

                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                            ></circle>

                            <path d="M12 7V12L15 14"></path>

                        </svg>

                    </span>

                    <span>Histórico</span>

                </a>

                <!-- PERFIL -->

                <a
                    href="{{ route('perfil') }}"
                    class="nav-item"
                >

                    <span class="nav-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                        >

                            <circle
                                cx="12"
                                cy="8"
                                r="4"
                            ></circle>

                            <path d="M4 21C4 16.6 7.6 14 12 14C16.4 14 20 16.6 20 21"></path>

                        </svg>

                    </span>

                    <span>Perfil</span>

                </a>

                <!-- AJUDA -->

                <a
                    href="{{ route('ajuda') }}"
                    class="nav-item"
                >

                    <span class="nav-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                        >

                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                            ></circle>

                            <path d="M12 11V16"></path>

                            <circle
                                cx="12"
                                cy="8"
                                r="0.7"
                            ></circle>

                        </svg>

                    </span>

                    <span>Ajuda</span>

                </a>

            </nav>

        </div>

        <!-- PARTE INFERIOR DA SIDEBAR -->

        <div class="sidebar-bottom">

            <!-- USUÁRIO -->

            <div class="user-profile">

                <div class="user-avatar">{{ $iniciais }}</div>

                <div>

                    <strong id="sidebarUserName">
                        {{ $funcionario->nome ?? $usuario->nome }}
                    </strong>

                    <span>
                        {{ $funcionario->funcao ?? 'Funcionário' }}
                    </span>

                </div>

            </div>

            <!-- STATUS DO SISTEMA -->

            <div class="working-status">

                <span class="status-dot"></span>

                <div>

                    <small>
                        Sistema disponível
                    </small>

                    <strong>
                        07h00 — 18h50
                    </strong>

                </div>

            </div>

            <!-- BOTÃO SAIR -->

            <button
                class="logout-button"
                id="logoutButton"
            >
                Sair do sistema
            </button>

        </div>

    </aside>

    <!-- ÁREA PRINCIPAL -->

    <main class="main-content">

        <!-- TOPBAR -->

        <header class="topbar">

            <!-- MENU MOBILE -->

            <div
                class="mobile-menu"
                id="mobileMenu"
            >

                <span></span>
                <span></span>
                <span></span>

            </div>

            <!-- TÍTULO -->

            <div class="page-title">

                <h1>
                    INÍCIO
                </h1>

            </div>

            <!-- STATUS SUPERIOR -->

            <div class="system-status">

                <span class="online-dot"></span>

                <strong id="currentTime">
                    10:14
                </strong>

                <span class="separator">
                    •
                </span>

                <span>
                    Expediente
                </span>

                <strong>
                    07:00–18:50
                </strong>

            </div>

        </header>

        <!-- CONTEÚDO DA FUNCIONARIOHOME -->

        <section class="content">

            <!-- CARDS SUPERIORES -->

            <div class="summary-grid">

                <!-- HORÁRIO ATUAL -->

                <div class="summary-card">

                    <div class="summary-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >

                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                            ></circle>

                            <path
                                d="M12 7V12L15 14"
                            ></path>

                        </svg>

                    </div>

                    <strong id="homeCurrentTime">
                        10:25
                    </strong>

                    <span>
                        Horário atual
                    </span>

                </div>

                <!-- CHAVES EM POSSE -->

                <div class="summary-card highlight">

                    <div class="summary-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >

                            <circle
                                cx="8"
                                cy="15"
                                r="4"
                            ></circle>

                            <path d="M11 12L19 4"></path>
                            <path d="M16 7L19 10"></path>
                            <path d="M18 5L21 8"></path>

                        </svg>

                    </div>

                    <strong id="myKey">{{ $chavesEmPosse }}</strong>

                    <span>
                        Chaves em sua posse
                    </span>

                </div>

                <!-- CHAVES DISPONÍVEIS -->

                <div class="summary-card">

                    <div class="summary-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >

                            <rect
                                x="3"
                                y="3"
                                width="7"
                                height="7"
                                rx="1"
                            ></rect>

                            <rect
                                x="14"
                                y="3"
                                width="7"
                                height="7"
                                rx="1"
                            ></rect>

                            <rect
                                x="3"
                                y="14"
                                width="7"
                                height="7"
                                rx="1"
                            ></rect>

                            <rect
                                x="14"
                                y="14"
                                width="7"
                                height="7"
                                rx="1"
                            ></rect>

                        </svg>

                    </div>

                    <strong id="availableKeys">
                        {{ $chavesDisponiveis }}
                    </strong>

                    <span>
                        Chaves disponíveis agora
                    </span>

                </div>

                <!-- PENDÊNCIAS -->

                <div class="summary-card">

                    <div class="summary-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >

                            <path
                                d="M12 3L21 20H3L12 3Z"
                            ></path>

                            <path
                                d="M12 9V13"
                            ></path>

                            <circle
                                cx="12"
                                cy="16.5"
                                r=".7"
                            ></circle>

                        </svg>

                    </div>

                    <strong>
                        0
                    </strong>

                    <span>
                        Pendências
                    </span>

                </div>

            </div>

            <!-- GRID PRINCIPAL -->

            <div class="main-grid">

                
        <!-- MINHA CHAVE -->

        
        <section class="keys-card">

            <div class="section-title">
                <span></span>
                <h2>MINHA CHAVE</h2>
            </div>

            @forelse ($minhasChaves as $chave)

                <div class="my-key-item">

                    <div class="my-key-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="8" cy="15" r="4"></circle>
                            <path d="M11 12L19 4"></path>
                            <path d="M16 7L19 10"></path>
                        </svg>
                    </div>

                    <div class="my-key-information">
                        <span class="my-key-label">CÓDIGO DA CHAVE</span>
                        <strong>{{ $chave->codigo }}</strong>
                        <small>
                            {{ $chave->ambiente->nome ?? 'Ambiente não identificado' }}
                        </small>
                    </div>

                    <span class="my-key-status">
                        Em uso
                    </span>

                </div>

            @empty

                <div class="no-key">
                    <strong>Nenhuma chave em uso</strong>
                    <p>Você não possui nenhuma chave retirada no momento.</p>
                </div>

            @endforelse

        </section>


                <!-- PAINEL DIREITO -->

                <div class="right-panel">

                    <!-- ACESSO RÁPIDO -->

                    <section class="shortcuts-card">

                        <div class="section-title">

                            <span></span>

                            <h2>
                                ACESSO RÁPIDO
                            </h2>

                        </div>

                        <button
                            class="shortcut-button red"
                            id="withdrawButton"
                        >
                            Retirar uma chave
                        </button>

                        <button
                            class="shortcut-button black"
                            id="returnButton"
                        >
                            Devolver uma chave
                        </button>

                        <button
                            class="shortcut-button white"
                            id="historyButton"
                        >
                            Ver histórico
                        </button>

                    </section>

                    
                    <!-- ÚLTIMAS MOVIMENTAÇÕES -->

                    <section class="recent-card">

                        <div class="section-title">

                            <span></span>

                            <h2>
                                ÚLTIMAS MOVIMENTAÇÕES
                            </h2>

                        </div>

                        @forelse ($ultimasMovimentacoes as $movimentacao)

                            <div class="movement-item">

                                <div class="movement-info">
                                    <strong>
                                        {{ $movimentacao->chave->codigo ?? 'Chave não identificada' }}
                                    </strong>

                                    <span>
                                        {{ \Carbon\Carbon::parse($movimentacao->data_retirada)->format('d/m/Y') }}
                                        às
                                        {{ $movimentacao->hora_retirada }}
                                    </span>
                                </div>

                                <span class="movement-status">
                                    {{ $movimentacao->situacao }}
                                </span>

                            </div>

                        @empty

                            <div class="no-movements" id="historyEmpty">
                                Nenhuma movimentação registrada.
                            </div>

                        @endforelse

                    </section>


                </div>

            </div>

        </section>

    </main>

</div>

<!-- JAVASCRIPT DA PÁGINA -->

@vite('resources/js/FuncionarioHome.js')

</body>

</html>
