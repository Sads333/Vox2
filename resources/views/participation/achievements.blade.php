<x-app-layout :title="'Conquistas'">
    <div class="dashboard-layout">@include('layouts.app-sidebar')<div class="dashboard-main">@include('layouts.app-topbar')<main class="dashboard-content">
        <section class="welcome-row"><div><span class="kicker">Participação estudantil</span><h1>Conquistas</h1><p>Seu nível aumenta conforme você participa.</p></div><div class="panel experience-card"><span>Experiência</span><strong>{{ $experience }} XP</strong><div class="experience-bar"><span style="width:{{ min(100, $experience % 100) }}%"></span></div></div></section>
        <section class="achievement-grid">
            @forelse($achievements as $achievement)
                <article class="panel achievement-card"><div class="empty-icon">{{ strtoupper(substr($achievement->name,0,1)) }}</div><span class="proposal-category">Conquista desbloqueada</span><h2>{{ $achievement->name }}</h2><p>{{ $achievement->description }}</p></article>
            @empty
                <article class="panel empty-state"><h3>Nenhuma conquista desbloqueada</h3><p>Publique uma proposta ou vote para começar.</p></article>
            @endforelse
        </section>
    </main></div></div>
</x-app-layout>
