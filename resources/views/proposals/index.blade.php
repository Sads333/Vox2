<x-app-layout :title="'Propostas'">
    <div class="dashboard-layout">
        @include('layouts.app-sidebar')
        <div class="dashboard-main">
            @include('layouts.app-topbar')
            <main class="dashboard-content">
                <section class="welcome-row"><div><span class="kicker">Ideias da comunidade</span><h1>Propostas</h1><p>Pesquise, filtre e participe das decisões da escola.</p></div><a class="button button-primary dashboard-primary" href="{{ route('proposals.create') }}">Nova proposta</a></section>
                <form class="proposal-filters" method="GET" action="{{ route('proposals.index') }}"><input name="search" value="{{ request('search') }}" placeholder="Pesquisar propostas"><select name="category"><option value="">Todas as categorias</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>@endforeach</select><select name="status"><option value="">Todas as situações</option>@foreach(['awaiting_moderation'=>'Aguardando moderação','in_voting'=>'Em votação','in_analysis'=>'Em análise','approved'=>'Aprovada','implementing'=>'Em implementação','completed'=>'Concluída','rejected'=>'Rejeitada'] as $value=>$label)<option value="{{ $value }}" @selected(request('status') == $value)>{{ $label }}</option>@endforeach</select><select name="sort"><option value="recent">Mais recentes</option><option value="popular" @selected(request('sort') == 'popular')>Mais populares</option></select><button class="button button-primary" type="submit">Filtrar</button></form>
                @if(session('success'))<div class="auth-status">{{ session('success') }}</div>@endif
                @if($proposals->isEmpty())<div class="panel empty-state"><div class="empty-icon">+</div><h3>Nenhuma proposta encontrada</h3><p>Tente outro filtro ou publique uma nova ideia.</p></div>@else<div class="proposal-grid">@foreach($proposals as $proposal)<article class="proposal-card-list"><span class="proposal-category">{{ $proposal->category?->name }}</span><h2><a href="{{ route('proposals.show',$proposal) }}">{{ $proposal->title }}</a></h2><p>{{ Str::limit($proposal->description,140) }}</p><div class="proposal-card-meta"><span>{{ $proposal->anonymous ? 'Autor protegido' : $proposal->author?->name }}</span><strong>{{ $proposal->created_at->format('d/m/Y') }} às {{ $proposal->created_at->format('H:i') }}</strong></div><div class="proposal-card-meta"><span>{{ $proposal->votes->count() }} votos</span><strong>{{ str_replace('_', ' ', $proposal->status) }}</strong></div></article>@endforeach</div><div class="pagination-wrap">{{ $proposals->links() }}</div>@endif
            </main>
        </div>
    </div>
</x-app-layout>
