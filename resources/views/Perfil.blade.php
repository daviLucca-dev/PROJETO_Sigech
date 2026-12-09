
<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIGECH — Meu Perfil</title>

    <link rel="icon" type="image/png" href="{{ asset('keyIcon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite([
        'resources/css/FuncionarioHome.css',
        'resources/css/Perfil.css'
    ])

</head>

<body>

<div class="app">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div>

            <!-- LOGO -->

            <div class="logo">
                <img src="{{ asset('SIGECHlogo.png') }}" alt="SIGECH">
            </div>

            <!-- MENU -->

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

                <!-- PERFIL ATIVO -->

                <a href="{{ route('perfil') }}" class="nav-item active">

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

        <!-- PARTE INFERIOR DA SIDEBAR -->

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

    <!-- ÁREA PRINCIPAL -->

    <main class="main-content">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="mobile-menu" id="mobileMenu">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="page-title">
                <h1>MEU PERFIL</h1>
            </div>

            <div class="system-status">

                <span class="online-dot"></span>

                <strong id="currentTime">10:14</strong>

                <span class="separator">•</span>

                <span>Expediente</span>

                <strong>07:00–18:50</strong>

            </div>

        </header>

        <!-- CONTEÚDO DO PERFIL -->

        <section class="content profile-content">

            

            <div class="profile-grid">

                <!-- INFORMAÇÕES PESSOAIS -->

                <section class="profile-information-card">

                    <div class="profile-user-header">

                        <div class="profile-main-avatar">
                            {{ $iniciais }}
                        </div>

                        <div>
                            <h2>{{ $funcionario->nome ?? $usuario->nome }}</h2>

                            <p>{{ $funcionario->funcao ?? 'Funcionário' }}</p>

                            <span class="profile-account-status">
                                {{ $usuario->situacao }}
                            </span>
                        </div>

                    </div>

                    <div class="profile-separator"></div>

                    <div class="profile-section-heading">
                        <span></span>
                        <h3>DADOS CADASTRAIS</h3>
                    </div>

                    <div class="profile-data-grid">

                        <div class="profile-data-item">
                            <label>Nome completo</label>
                            <strong>{{ $funcionario->nome ?? $usuario->nome }}</strong>
                        </div>

                        <div class="profile-data-item">
                            <label>E-mail</label>
                            <strong>{{ $usuario->email }}</strong>
                        </div>

                        <div class="profile-data-item">
                            <label>Função</label>
                            <strong>{{ $funcionario->funcao ?? 'Não informada' }}</strong>
                        </div>

                        <div class="profile-data-item">
                            <label>Perfil de acesso</label>
                            <strong>{{ $usuario->perfil }}</strong>
                        </div>

                    </div>

                    <div class="profile-information-note">
                        Para atualizar seus dados cadastrais, procure a gestão responsável pelo SIGECH.
                    </div>

                </section>

                <!-- SEGURANÇA -->

                <section class="profile-security-card">

                    <div class="profile-section-heading">
                        <span></span>
                        <h3>SEGURANÇA DA CONTA</h3>
                    </div>

                    <p class="security-description">
                        Altere sua senha de acesso ao sistema.
                    </p>

                    <div class="profile-separator"></div>

                    <form id="passwordForm">

                        <div class="profile-input-group">

                            <label for="senha_atual">Senha atual</label>

                            <input
                                type="password"
                                id="senha_atual"
                                placeholder="Digite sua senha atual"
                                required
                            >

                        </div>

                        <div class="profile-input-group">

                            <label for="nova_senha">Nova senha</label>

                            <input
                                type="password"
                                id="nova_senha"
                                placeholder="Digite sua nova senha"
                                minlength="6"
                                required
                            >

                        </div>

                        <div class="profile-input-group">

                            <label for="nova_senha_confirmation">Confirmar nova senha</label>

                            <input
                                type="password"
                                id="nova_senha_confirmation"
                                placeholder="Confirme sua nova senha"
                                minlength="6"
                                required
                            >

                        </div>

                        <p class="security-hint">
                            Utilize pelo menos 6 caracteres.
                        </p>

                        <div id="passwordMessage" class="password-message"></div>

                        <button type="submit" id="changePasswordButton">
                            ALTERAR SENHA
                        </button>

                    </form>

                </section>

            </div>

        </section>

    </main>

</div>

<!-- JAVASCRIPT -->

@vite('resources/js/FuncionarioHome.js')
@vite('resources/js/Perfil.js')

</body>
</html>
