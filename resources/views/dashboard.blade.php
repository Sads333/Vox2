<x-app-layout :title="'Visão geral'">
    <div class="dashboard-layout">
        @include('layouts.app-sidebar')
        <div class="vox-main">
            @include('layouts.app-topbar')

            <main class="vox-workspace">
                <section class="vox-page-head">
                    <div><span class="vox-eyebrow">Democracia escolar</span><h1>Visão geral</h1><p>Olá, {{ explode(' ', auth()->user()->name)[0] }}. Veja como sua escola está participando.</p></div>
                    <div class="vox-range" role="group" aria-label="Período"><button type="button">7D</button><button type="button" class="active">30D</button><button type="button">90D</button><button type="button">12M</button></div>
                </section>

                <section class="vox-kpis" aria-label="Indicadores principais">
                    <article class="vox-kpi"><div><span>Participantes</span><strong>{{ $participantCount }}</strong></div><span class="vox-trend good">+12%</span><div class="vox-spark"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                    <article class="vox-kpi"><div><span>Propostas</span><strong>{{ $proposalCount }}</strong></div><span class="vox-trend good">+8%</span><div class="vox-spark"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                    <article class="vox-kpi"><div><span>Em votação</span><strong>{{ $votingCount }}</strong></div><span class="vox-trend neutral">ativo</span><div class="vox-spark coral"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                    <article class="vox-kpi"><div><span>Aprovadas</span><strong>{{ $approvedCount }}</strong></div><span class="vox-trend good">+5%</span><div class="vox-spark violet"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                </section>

                <section class="vox-analytics-grid">
                    <article class="vox-card vox-chart-card">
                        <div class="vox-card-head"><div><h2>Participação da comunidade</h2><p>Últimos 30 dias</p></div><a class="vox-icon-link" href="{{ route('proposals.index') }}" aria-label="Ver propostas">↗</a></div>
                        <div class="vox-chart"><div class="vox-chart-y"><span>100%</span><span>75%</span><span>50%</span><span>25%</span><span>0%</span></div><svg viewBox="0 0 760 250" role="img" aria-label="Gráfico de participação"><defs><linearGradient id="voxArea" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="var(--vox-accent)" stop-opacity=".24"/><stop offset="1" stop-color="var(--vox-accent)" stop-opacity="0"/></linearGradient></defs><g class="vox-grid-lines"><line x1="0" y1="20" x2="760" y2="20"/><line x1="0" y1="76" x2="760" y2="76"/><line x1="0" y1="132" x2="760" y2="132"/><line x1="0" y1="188" x2="760" y2="188"/><line x1="0" y1="244" x2="760" y2="244"/></g><path class="vox-chart-area" d="M0 205 C70 180 95 190 150 150 S260 210 320 126 S430 150 490 92 S610 118 760 42 L760 244 L0 244 Z" fill="url(#voxArea)"/><path class="vox-chart-line" d="M0 205 C70 180 95 190 150 150 S260 210 320 126 S430 150 490 92 S610 118 760 42"/><circle cx="760" cy="42" r="5" class="vox-chart-dot"/></svg><div class="vox-chart-x"><span>10 nov</span><span>17 nov</span><span>24 nov</span><span>30 nov</span></div></div>
                    </article>
                    <article class="vox-card vox-category-card"><div class="vox-card-head"><div><h2>Por categoria</h2><p>Ideias publicadas</p></div></div><div class="vox-category-list">@forelse($categories->take(5)->values() as $index => $category)@php $width=max(18,92-$index*13); @endphp<div class="vox-category-row"><div><span>{{ $category->name }}</span><strong>{{ $recentProposals->where('category_id',$category->id)->count() }}</strong></div><div class="vox-category-track"><span style="width:{{ $width }}%"></span></div></div>@empty<div class="vox-empty">Nenhuma categoria cadastrada.</div>@endforelse</div></article>
                </section>

                <section class="vox-card vox-table-card">
                    <div class="vox-card-head"><div><h2>Propostas recentes</h2><p>{{ $proposalCount }} no total</p></div><a class="vox-button-secondary" href="{{ route('proposals.index') }}">Ver todas</a></div>
                    <div class="vox-table-wrap">
                        <table><thead><tr><th>Proposta</th><th>Categoria</th><th>Situação</th><th>Publicado em</th><th></th></tr></thead><tbody>
                        @forelse($recentProposals as $proposal)
                            <tr><td><div class="vox-proposal-cell"><span>{{ strtoupper(substr($proposal->title,0,1)) }}</span><div><strong>{{ $proposal->title }}</strong><small>{{ $proposal->anonymous ? 'Autor protegido' : ($proposal->author?->name ?? 'Comunidade') }}</small></div></div></td><td>{{ $proposal->category?->name ?? 'Outros' }}</td><td><span class="vox-status {{ str_contains($proposal->status,'approved') ? 'success' : (str_contains($proposal->status,'rejected') ? 'danger' : '') }}">{{ str_replace('_',' ', $proposal->status) }}</span></td><td>{{ $proposal->created_at?->format('d/m/Y') }} às {{ $proposal->created_at?->format('H:i') }}</td><td><a class="vox-row-action" href="{{ route('proposals.show',$proposal) }}">Abrir</a></td></tr>
                        @empty
                            <tr><td colspan="5"><div class="vox-empty-table"><strong>Nenhuma proposta ainda</strong><span>Publique a primeira ideia da comunidade.</span><a class="vox-button-primary" href="{{ route('proposals.create') }}">Nova proposta</a></div></td></tr>
                        @endforelse
                        </tbody></table>
                    </div>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
