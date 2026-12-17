<x-app-layout :title="'Administração'">
    <div class="dashboard-layout">
        @include('layouts.app-sidebar')
        <div class="vox-main">
            @include('layouts.app-topbar')
            <main class="vox-workspace">
                <section class="vox-page-head"><div><span class="vox-eyebrow">Centro de controle</span><h1>Administração</h1><p>Gerencie usuários, propostas e a comunidade da escola.</p></div><div class="vox-range"><button type="button">Hoje</button><button type="button" class="active">Agora</button></div></section>

                <section class="vox-kpis vox-admin-kpis"><article class="vox-kpi"><div><span>Usuários</span><strong>{{ $userCount }}</strong></div><span class="vox-trend good">ativo</span></article><article class="vox-kpi"><div><span>Propostas</span><strong>{{ $proposalCount }}</strong></div><span class="vox-trend neutral">base</span></article><article class="vox-kpi"><div><span>Denúncias pendentes</span><strong>{{ $reportCount }}</strong></div><span class="vox-trend {{ $reportCount > 0 ? 'danger' : 'good' }}">{{ $reportCount > 0 ? 'atenção' : 'ok' }}</span></article><article class="vox-kpi"><div><span>Ações rápidas</span><strong>3</strong></div><span class="vox-trend good">disponível</span></article></section>

                <section class="vox-analytics-grid vox-admin-grid"><article class="vox-card"><div class="vox-card-head"><div><h2>Moderação</h2><p>Áreas administrativas</p></div></div><div class="vox-admin-actions"><a href="{{ route('admin.proposals') }}"><span>01</span><div><strong>Propostas</strong><small>Aprovar, rejeitar ou atualizar</small></div><b>→</b></a><a href="{{ route('admin.users') }}"><span>02</span><div><strong>Usuários</strong><small>Gerenciar papéis e acesso</small></div><b>→</b></a><a href="{{ route('admin.categories') }}"><span>03</span><div><strong>Categorias</strong><small>Criar ou organizar temas</small></div><b>→</b></a></div></article><article class="vox-card"><div class="vox-card-head"><div><h2>Denúncias recentes</h2><p>{{ $reportCount }} pendentes</p></div></div><div class="vox-report-list">@forelse($recentReports as $report)<article><div><strong>{{ $report->reason }}</strong><small>{{ $report->details ?? 'Sem detalhes adicionais.' }}</small></div>@if($report->status === 'pending')<div class="vox-report-actions"><form method="POST" action="{{ route('admin.reports.resolve',$report) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="resolved"><button type="submit">Resolver</button></form><form method="POST" action="{{ route('admin.reports.resolve',$report) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button type="submit">Rejeitar</button></form></div>@else<span class="vox-status success">{{ $report->status }}</span>@endif</article>@empty<div class="vox-empty">Nenhuma denúncia registrada.</div>@endforelse</div></article></section>
            </main>
        </div>
    </div>
</x-app-layout>
