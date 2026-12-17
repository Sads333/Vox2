<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <link rel="icon" href="{{ asset('images/vox.png') }}" type="image/png">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="VOX — democracia escolar para publicar ideias, votar e transformar a escola.">
    <title>VOX — Sua voz transforma a escola</title>
    @vite(['resources/css/app.css', 'resources/css/proposal-follow.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header" id="inicio">
        <div class="container nav-wrap">
            <a class="brand" href="#inicio" aria-label="VOX, início">
                <x-application-logo />
                <span>VOX</span>
            </a>

            <nav class="desktop-nav" aria-label="Navegação principal">
                <a href="#como-funciona">Como funciona</a>
                <a href="#participacao">Participação</a>
                <a href="#beneficios">Benefícios</a>
            </nav>

            <div class="nav-actions">
                <button class="icon-button theme-toggle" type="button" aria-label="Alternar tema">
                    <svg class="sun-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.66 6.34l1.41-1.41"/></svg>
                    <svg class="moon-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.4 15.2A8.5 8.5 0 0 1 8.8 3.6a8.5 8.5 0 1 0 11.6 11.6Z"/></svg>
                </button>
                <a class="button button-ghost desktop-action" href="/login">Entrar</a>
                <a class="button button-primary desktop-action" href="/register">Criar conta</a>
                <button class="icon-button menu-toggle" type="button" aria-label="Abrir menu" aria-expanded="false">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>

        <nav class="mobile-nav" aria-label="Navegação móvel">
            <a href="#como-funciona">Como funciona</a>
            <a href="#participacao">Participação</a>
            <a href="#beneficios">Benefícios</a>
            <a href="/login">Entrar</a>
            <a class="button button-primary" href="/register">Criar conta</a>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-grid container">
                <div class="hero-copy">
                    <div class="eyebrow"><span></span> Democracia escolar em ação</div>
                    <h1>Sua voz<br><em>transforma</em> a escola.</h1>
                    <p>Publique ideias, participe de decisões e acompanhe cada proposta da votação até a realização.</p>
                    <div class="hero-actions">
                        <a class="button button-primary button-large" href="/register">Participar agora</a>
                        <a class="text-link" href="#como-funciona">Conhecer a plataforma <span>→</span></a>
                    </div>
                    <div class="trust-row">
                        <div class="avatar-stack" aria-hidden="true">
                            <span>AM</span><span>LC</span><span>JR</span>
                        </div>
                        <p><strong>Comunidade ativa</strong><br>Estudantes construindo mudanças</p>
                    </div>
                </div>

                <div class="hero-visual" aria-label="Prévia da plataforma VOX">
                    <div class="visual-dots"></div>
                    <article class="proposal-card proposal-featured">
                        <div class="proposal-top">
                            <span class="category"><span></span> Sustentabilidade</span>
                            <span class="status">Em votação</span>
                        </div>
                        <h2>Horta escolar comunitária</h2>
                        <p>Transformar o espaço ao lado da biblioteca em uma horta para a comunidade.</p>
                        <div class="vote-meta">
                            <div><strong>124</strong><span> votos favoráveis</span></div>
                            <div class="progress"><span></span></div>
                        </div>
                        <div class="proposal-footer">
                            <span>Prazo: 5 dias</span>
                            <button type="button">Ver proposta</button>
                        </div>
                    </article>
                    <article class="mini-card mini-poll">
                        <span class="mini-label">Enquete ativa</span>
                        <strong>Qual atividade devemos realizar no evento?</strong>
                        <div class="poll-option"><span>Feira cultural</span><strong>62%</strong></div>
                        <div class="poll-bar"><span></span></div>
                    </article>
                    <article class="mini-card mini-impact">
                        <span class="impact-icon">✓</span>
                        <div><strong>18 propostas</strong><span>concretizadas</span></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="stats" aria-label="Indicadores da plataforma">
            <div class="container stats-grid">
                <div><strong>1.240+</strong><span>Participantes</span></div>
                <div><strong>86</strong><span>Propostas enviadas</span></div>
                <div><strong>18</strong><span>Ideias realizadas</span></div>
                <div><strong>73%</strong><span>Índice de participação</span></div>
            </div>
        </section>

        <section class="section" id="como-funciona">
            <div class="container">
                <div class="section-heading">
                    <div><span class="kicker">Simples e transparente</span><h2>Da ideia à mudança</h2></div>
                    <p>Uma jornada clara para que toda a comunidade escolar participe das decisões.</p>
                </div>
                <div class="steps-grid">
                    <article class="step-card">
                        <span class="step-number">01</span>
                        <div class="step-icon"><svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></div>
                        <h3>Envie uma proposta</h3>
                        <p>Descreva o problema, explique sua ideia e informe os benefícios para a escola.</p>
                    </article>
                    <article class="step-card">
                        <span class="step-number">02</span>
                        <div class="step-icon blue"><svg viewBox="0 0 24 24"><path d="M5 12l4 4L19 6"/></svg></div>
                        <h3>Vote e debata</h3>
                        <p>A comunidade analisa, comenta e vota nas propostas que estão em votação.</p>
                    </article>
                    <article class="step-card">
                        <span class="step-number">03</span>
                        <div class="step-icon green"><svg viewBox="0 0 24 24"><path d="M3 12h18M12 3v18M7 7l10 10M17 7 7 17"/></svg></div>
                        <h3>Acompanhe a realização</h3>
                        <p>Receba atualizações sobre aprovação, implementação e conclusão das ideias.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section participation" id="participacao">
            <div class="container participation-grid">
                <div class="participation-copy">
                    <span class="kicker">Participação democrática</span>
                    <h2>Toda opinião pode abrir caminho para uma mudança.</h2>
                    <p>O VOX dá voz aos estudantes e organiza a participação em um espaço seguro, transparente e acompanhado pela escola.</p>
                    <ul>
                        <li><span>✓</span> Uma pessoa, um voto por proposta</li>
                        <li><span>✓</span> Identidade protegida em propostas anônimas</li>
                        <li><span>✓</span> Histórico público das mudanças aprovadas</li>
                    </ul>
                    <a class="button button-dark button-large" href="/register">Começar a participar</a>
                </div>
                <div class="community-panel">
                    <div class="panel-top"><span>Participação da semana</span><strong>+18%</strong></div>
                    <div class="chart-bars" aria-label="Gráfico de participação semanal">
                        <div style="--h:42%"><span>S</span></div><div style="--h:58%"><span>T</span></div><div style="--h:48%"><span>Q</span></div><div style="--h:78%"><span>Q</span></div><div style="--h:68%"><span>S</span></div><div class="active" style="--h:92%"><span>S</span></div><div style="--h:64%"><span>D</span></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section benefits" id="beneficios">
            <div class="container">
                <div class="section-heading centered">
                    <span class="kicker">Mais participação, melhores decisões</span>
                    <h2>Uma plataforma feita para sua comunidade</h2>
                </div>
                <div class="benefit-grid">
                    <article><span>01</span><h3>Transparência</h3><p>Acompanhe resultados e decisões em cada etapa.</p></article>
                    <article><span>02</span><h3>Segurança</h3><p>Autenticação, moderação e proteção de dados.</p></article>
                    <article><span>03</span><h3>Engajamento</h3><p>Pontos, conquistas e reconhecimento à participação.</p></article>
                </div>
            </div>
        </section>

        <section class="cta-section">
            <div class="container cta-box">
                <div><span class="kicker light">Pronto para participar?</span><h2>Sua próxima ideia pode melhorar a escola inteira.</h2></div>
                <a class="button button-white button-large" href="/register">Criar minha conta</a>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-grid">
            <div><a class="brand" href="#inicio"><x-application-logo /><span>VOX</span></a><p>Democracia escolar em movimento.</p></div>
            <div><strong>Plataforma</strong><a href="#como-funciona">Como funciona</a><a href="#participacao">Participação</a></div>
            <div><strong>Acesso</strong><a href="/login">Entrar</a><a href="/register">Criar conta</a></div>
        </div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} VOX</span><span>Sua voz transforma a escola.</span></div>
    </footer>
</body>
</html>
