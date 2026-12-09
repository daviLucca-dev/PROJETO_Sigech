
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIGECH — Ajuda</title>

    <link rel="icon" type="image/png" href="{{ asset('keyIcon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite([
        'resources/css/FuncionarioHome.css',
        'resources/css/Ajuda.css'
    ])
</head>

<body>

<div class="app">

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

                <a href="{{ route('ajuda') }}" class="nav-item active">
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
                    <strong id="sidebarUserName">
                        {{ $funcionario->nome ?? $usuario->nome }}
                    </strong>
                    <span>
                        {{ $funcionario->funcao ?? 'Funcionário' }}
                    </span>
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

    <main class="main-content">

        <header class="topbar">

            <div class="mobile-menu" id="mobileMenu">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="page-title">
                <h1>AJUDA</h1>
            </div>

            <div class="system-status">
                <span class="online-dot"></span>
                <strong id="currentTime">10:14</strong>
                <span class="separator">•</span>
                <span>Expediente</span>
                <strong>07:00–18:50</strong>
            </div>

        </header>

        <section class="content help-content">

            <div class="help-banner">

                <div class="help-banner-text">
                    <span class="help-eyebrow">CENTRAL DE ORIENTAÇÕES</span>

                    <h2>Como podemos ajudar?</h2>

                    <p>
                        Encontre orientações para utilizar o SIGECH
                        e realizar suas movimentações de chaves.
                    </p>
                </div>

                <div class="help-banner-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 11V16"></path>
                        <circle cx="12" cy="8" r="0.7"></circle>
                    </svg>
                </div>

            </div>

            <div class="help-section-heading">
                <div>
                    <span class="help-eyebrow">PASSO A PASSO</span>
                    <h2>Como utilizar o sistema</h2>
                    <p>Conheça as principais funcionalidades disponíveis.</p>
                </div>
            </div>

            <div class="help-guide-grid">

                <article class="help-guide-card">
                    <div class="help-guide-number">01</div>

                    <div class="help-guide-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="8" cy="15" r="4"></circle>
                            <path d="M11 12L19 4"></path>
                            <path d="M16 7L19 10"></path>
                        </svg>
                    </div>

                    <h3>Retirar uma chave</h3>

                    <p>
                        Acesse <strong>Retirar Chave</strong>, consulte as
                        opções disponíveis, selecione a chave desejada
                        e confirme a retirada.
                    </p>

                    <a href="{{ route('retirar.chave') }}" class="help-card-link">
                        Acessar retirada <span>→</span>
                    </a>
                </article>

                <article class="help-guide-card">
                    <div class="help-guide-number">02</div>

                    <div class="help-guide-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M4 12A8 8 0 1 0 12 4"></path>
                            <path d="M4 4V10H10"></path>
                        </svg>
                    </div>

                    <h3>Devolver uma chave</h3>

                    <p>
                        Entre em <strong>Devolver Chave</strong>, escolha
                        uma chave que esteja em sua posse e confirme
                        a devolução.
                    </p>

                    <a href="{{ route('devolver.chave') }}" class="help-card-link">
                        Acessar devolução <span>→</span>
                    </a>
                </article>

                <article class="help-guide-card">
                    <div class="help-guide-number">03</div>

                    <div class="help-guide-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M4 6H20"></path>
                            <path d="M4 12H20"></path>
                            <path d="M4 18H20"></path>
                        </svg>
                    </div>

                    <h3>Consultar movimentações</h3>

                    <p>
                        Em <strong>Minhas Movimentações</strong>, acompanhe
                        as retiradas e devoluções realizadas em sua conta.
                    </p>

                    <a href="{{ route('minhas.movimentacoes') }}" class="help-card-link">
                        Ver movimentações <span>→</span>
                    </a>
                </article>

                <article class="help-guide-card">
                    <div class="help-guide-number">04</div>

                    <div class="help-guide-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 7V12L15 14"></path>
                        </svg>
                    </div>

                    <h3>Consultar o histórico</h3>

                    <p>
                        Acesse o histórico para consultar os registros
                        de movimentação das chaves no sistema.
                    </p>

                    <a href="{{ route('historico') }}" class="help-card-link">
                        Acessar histórico <span>→</span>
                    </a>
                </article>

            </div>

            <div class="help-faq-section">

                <div class="help-section-heading">
                    <div>
                        <span class="help-eyebrow">DÚVIDAS FREQUENTES</span>
                        <h2>Precisa de mais informações?</h2>
                        <p>Confira as respostas para algumas dúvidas comuns.</p>
                    </div>
                </div>

                <div class="help-faq-list">

                    <details class="help-faq-item">
                        <summary>
                            Como sei se uma chave está disponível?
                            <span class="faq-plus"></span>
                        </summary>
                        <p>
                            Na página de retirada, consulte a lista de chaves.
                            As opções disponíveis poderão ser selecionadas
                            para iniciar uma retirada.
                        </p>
                    </details>

                    <details class="help-faq-item">
                        <summary>
                            Posso retirar uma chave que já está em uso?
                            <span class="faq-plus"></span>
                        </summary>
                        <p>
                            Não. Uma chave que já possui uma retirada em
                            andamento não está disponível para uma nova
                            retirada até que seja devolvida.
                        </p>
                    </details>

                    <details class="help-faq-item">
                        <summary>
                            Onde encontro minhas chaves retiradas?
                            <span class="faq-plus"></span>
                        </summary>
                        <p>
                            Você pode consultar suas chaves em posse na
                            página inicial e acompanhar os registros em
                            Minhas Movimentações.
                        </p>
                    </details>

                    <details class="help-faq-item">
                        <summary>
                            Como consulto uma movimentação antiga?
                            <span class="faq-plus"></span>
                        </summary>
                        <p>
                            Acesse a opção Histórico para consultar os
                            registros de movimentação disponíveis no sistema.
                        </p>
                    </details>

                    <details class="help-faq-item">
                        <summary>
                            O que devo fazer se uma chave não aparecer?
                            <span class="faq-plus"></span>
                        </summary>
                        <p>
                            Confira se a chave está cadastrada e se não
                            existe uma movimentação em andamento. Caso
                            o problema continue, procure a gestão responsável
                            pelo controle das chaves.
                        </p>
                    </details>

                    <details class="help-faq-item">
                        <summary>
                            O que acontece se eu esquecer minha senha?
                            <span class="faq-plus"></span>
                        </summary>
                        <p>
                            Utilize a opção de recuperação de senha
                            disponível na tela de login, caso esteja
                            habilitada no sistema.
                        </p>
                    </details>

                </div>

            </div>

            <div class="help-notice">
                <div class="help-notice-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 3L21 20H3L12 3Z"></path>
                        <path d="M12 9V13"></path>
                        <circle cx="12" cy="16.5" r=".7"></circle>
                    </svg>
                </div>

                <div>
                    <strong>Importante</strong>
                    <p>
                        Utilize as chaves com responsabilidade e registre
                        corretamente todas as retiradas e devoluções.
                        Isso ajuda a manter o controle e a disponibilidade
                        dos ambientes.
                    </p>
                </div>
            </div>

        </section>

    </main>

</div>

@vite('resources/js/FuncionarioHome.js')

</body>
</html>
