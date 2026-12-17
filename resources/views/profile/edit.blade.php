<x-app-layout :title="'Meu perfil'">
    <div class="dashboard-layout">
        @include('layouts.app-sidebar')
        <div class="dashboard-main">
            @include('layouts.app-topbar')
            <main class="dashboard-content profile-content">
                <section class="student-profile-hero">
                    <div class="profile-grid-pattern" aria-hidden="true"></div>
                    <div class="profile-identity">
                        <div class="profile-avatar-large">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}<span></span></div>
                        <div><span class="profile-role">{{ auth()->user()->role === 'admin' ? 'Administradora(o)' : (auth()->user()->role === 'moderator' ? 'Moderadora(o)' : 'Estudante') }}</span><h1>{{ auth()->user()->name }}</h1><p>{{ auth()->user()->email }}</p></div>
                    </div>
                    <div class="profile-level">
                        <div><span>Nível {{ floor(auth()->user()->experience / 100) + 1 }}</span><strong>{{ auth()->user()->experience }} XP</strong></div>
                        <div class="profile-level-bar"><span style="width:{{ auth()->user()->experience % 100 }}%"></span></div>
                        <small>{{ 100 - (auth()->user()->experience % 100) }} XP para subir</small>
                    </div>
                </section>

                <section class="profile-action-row">
                    <a href="{{ route('proposals.create') }}"><span>+</span><div><strong>Criar proposta</strong><small>Transforme uma ideia em ação</small></div></a>
                    <a href="{{ route('proposals.index') }}"><span>↗</span><div><strong>Explorar ideias</strong><small>Vote e participe das decisões</small></div></a>
                    <a href="{{ route('achievements.index') }}"><span>◆</span><div><strong>Ver conquistas</strong><small>Confira seu progresso</small></div></a>
                </section>

                @if(session('status') === 'profile-updated')<div class="auth-status">Perfil atualizado com sucesso.</div>@endif
                @if(session('status') === 'password-updated')<div class="auth-status">Senha alterada com sucesso.</div>@endif

                <section class="profile-grid">
                    <article class="panel profile-section">
                        @include('profile.partials.update-profile-information-form')
                    </article>
                    <article class="panel profile-section">
                        @include('profile.partials.update-password-form')
                    </article>
                    <article class="panel profile-section danger-section">
                        @include('profile.partials.delete-user-form')
                    </article>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
