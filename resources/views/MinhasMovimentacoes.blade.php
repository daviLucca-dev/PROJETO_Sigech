
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIGECH — Minhas Movimentações</title>

    <link rel="icon" type="image/png" href="{{ asset('keyIcon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite([
        'resources/css/FuncionarioHome.css',
        'resources/css/RetirarChave.css',
        'resources/css/MinhasMovimentacoes.css'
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

                <a href="{{ route('retirar.chave') }}" class="nav-item">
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

                <a href="{{ route('minhas.movimentacoes') }}" class="nav-item active">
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
                <h1>MINHAS MOVIMENTAÇÕES</h1>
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

           


            <!-- INDICADORES -->

            <section class="movement-summary">

                <article class="summary-card">
                    <span>TOTAL DE MOVIMENTAÇÕES</span>
                    <strong>{{ $movimentacoes->count() }}</strong>
                </article>

                <article class="summary-card">
                    <span>EM ANDAMENTO</span>
                    <strong>{{ $movimentacoes->where('situacao', 'Em andamento')->count() }}</strong>
                </article>

                <article class="summary-card">
                    <span>CONCLUÍDAS</span>
                    <strong>{{ $movimentacoes->where('situacao', 'Concluída')->count() }}</strong>
                </article>

            </section>


            <!-- HISTÓRICO -->

            <section class="movement-section">

                <div class="section-heading">
                    <div>
                        <h3>HISTÓRICO DE MOVIMENTAÇÕES</h3>
                        <p>Acompanhe os registros das chaves vinculadas ao seu usuário.</p>
                    </div>
                </div>


                @if ($movimentacoes->isEmpty())

                    <div class="empty-state">
                        <h3>Nenhuma movimentação encontrada</h3>

                        <p>
                            Quando você realizar uma retirada de chave,
                            os registros aparecerão nesta página.
                        </p>
                    </div>

                @else

                    <div class="movement-list">

                        @foreach ($movimentacoes as $movimentacao)

                            <article class="movement-card">

                                <div class="movement-card-header">

                                    <div>
                                        <span class="key-label">CÓDIGO DA CHAVE</span>

                                        <h3>
                                            {{ $movimentacao->chave->codigo ?? 'Chave não identificada' }}
                                        </h3>
                                    </div>

                                    <span class="movement-status
                                        {{ $movimentacao->situacao === 'Concluída' ? 'completed' : 'in-progress' }}">
                                        {{ $movimentacao->situacao }}
                                    </span>

                                </div>


                                <div class="movement-environment">

                                    <span>AMBIENTE</span>

                                    <strong>
                                        {{ $movimentacao->chave->ambiente->nome ?? 'Ambiente não identificado' }}
                                    </strong>

                                    <small>
                                        {{ $movimentacao->chave->ambiente->bloco ?? 'Bloco não informado' }}
                                    </small>

                                </div>


                                <div class="movement-details">

                                    <div>
                                        <span>RETIRADA</span>

                                        <strong>
                                            {{ \Carbon\Carbon::parse($movimentacao->data_retirada)->format('d/m/Y') }}
                                        </strong>

                                        <small>
                                            {{ $movimentacao->hora_retirada }}
                                        </small>
                                    </div>

                                    <div>
                                        <span>DEVOLUÇÃO</span>

                                        @if ($movimentacao->data_devolucao)

                                            <strong>
                                                {{ \Carbon\Carbon::parse($movimentacao->data_devolucao)->format('d/m/Y') }}
                                            </strong>

                                            <small>
                                                {{ $movimentacao->hora_devolucao }}
                                            </small>

                                        @else

                                            <strong>Não devolvida</strong>
                                            <small>Em andamento</small>

                                        @endif

                                    </div>

                                    <div>
                                        <span>TEMPO DE UTILIZAÇÃO</span>

                                        @if ($movimentacao->tempo_utilizacao !== null)

                                            <strong>
                                                {{ intdiv($movimentacao->tempo_utilizacao, 60) }}h
                                                {{ $movimentacao->tempo_utilizacao % 60 }}min
                                            </strong>

                                        @else

                                            <strong>Em andamento</strong>

                                        @endif

                                    </div>

                                </div>

                            </article>

                        @endforeach

                    </div>

                @endif

            </section>

        </section>

    </main>

</div>


@vite('resources/js/FuncionarioHome.js')

</body>
</html>
