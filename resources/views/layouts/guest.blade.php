<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <link rel="icon" href="{{ asset('images/vox.png') }}" type="image/png">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'VOX' }} — VOX</title>
    @vite(['resources/css/app.css', 'resources/css/proposal-follow.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-story">
            <a class="brand auth-brand" href="/" aria-label="Ir para a página inicial">
                <x-application-logo />
                <span>VOX</span>
            </a>
            <svg class="auth-dialogue" viewBox="0 0 420 230" aria-hidden="true">
                <g transform="rotate(9 275 105)">
                    <path fill="#ffbb89" d="M207 38h124q29 0 29 29v55q0 29-29 29v28l-39-28h-85q-29 0-29-29V67q0-29 29-29"/>
                    <path d="m256 94 15 15 31-34" stroke="#432978" stroke-width="10" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                <g transform="rotate(-9 140 135)">
                    <path fill="#f8f7ff" d="M82 70h114q32 0 32 32v47q0 32-32 32h-69l-43 29v-29q-34 0-34-32v-47q0-32 32-32"/>
                    <g fill="#604bdf"><circle cx="105" cy="126" r="10"/><circle cx="139" cy="126" r="10"/><circle cx="173" cy="126" r="10"/></g>
                </g>
                <path fill="#e1daff" d="M95 5q3 25 27 27-24 3-27 27-3-24-27-27Q92 30 95 5M381 145q2 17 18 19-16 2-18 19-2-17-18-19 16-2 18-19"/>
            </svg>
            <div class="auth-story-copy">
                <span class="kicker">Democracia escolar</span>
                <h1>Sua voz pode<br><em>transformar</em> a escola.</h1>
                <p>Uma comunidade organizada para ouvir ideias, votar em mudanças e acompanhar resultados.</p>
            </div>

        </section>

        <section class="auth-panel">
            <a class="auth-mobile-brand brand" href="/">
                <x-application-logo />
                <span>VOX</span>
            </a>
            <button class="icon-button auth-theme theme-toggle" type="button" aria-label="Alternar tema">
                <svg class="sun-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.66 6.34l1.41-1.41"/></svg>
                <svg class="moon-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.4 15.2A8.5 8.5 0 0 1 8.8 3.6a8.5 8.5 0 1 0 11.6 11.6Z"/></svg>
            </button>
            <div class="auth-card">
                {{ $slot }}
            </div>
        </section>
    </main>
</body>
</html>
