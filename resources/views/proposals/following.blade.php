<x-app-layout :title="'Acompanhando propostas'">
    <div class="dashboard-layout">
        @include('layouts.app-sidebar')
        <div class="vox-main">
            @include('layouts.app-topbar')
            <main class="vox-workspace">
                <section class="vox-page-head">
                    <div><span class="vox-eyebrow">Seu radar</span><h1>Acompanhando</h1><p>Atualizações das propostas que você escolheu seguir.</p></div>
                    <a class="vox-button-secondary" href="{{ route('proposals.index') }}">Explorar propostas</a>
                </section>

                @if(session('success'))<div class="auth-status">{{ session('success') }}</div>@endif

                @if($proposals->isEmpty())
                    <section class="vox-card vox-follow-empty"><span aria-hidden="true">◎</span><h2>Seu radar está vazio</h2><p>Acompanhe propostas para receber atualizações quando a comunidade decidir os próximos passos.</p><a class="vox-button-primary" href="{{ route('proposals.index') }}">Encontrar propostas</a></section>
                @else
                    <section class="proposal-grid vox-follow-grid">
                        @foreach($proposals as $proposal)
                            <article class="proposal-card-list">
                                <span class="proposal-category">{{ $proposal->category?->name ?? 'Comunidade' }}</span>
                                <h2><a href="{{ route('proposals.show', $proposal) }}">{{ $proposal->title }}</a></h2>
                                <p>{{ Str::limit($proposal->description, 140) }}</p>
                                <div class="proposal-card-meta"><span class="vox-status">{{ str_replace('_', ' ', $proposal->status) }}</span><strong>{{ $proposal->created_at->format('d/m/Y H:i') }}</strong></div>
                                <div class="proposal-follow-footer"><span>{{ $proposal->votes->count() }} votos</span><a href="{{ route('proposals.show', $proposal) }}">Abrir proposta →</a></div>
                            </article>
                        @endforeach
                    </section>
                    <div class="pagination-wrap">{{ $proposals->links() }}</div>
                @endif
            </main>
        </div>
    </div>
</x-app-layout>
