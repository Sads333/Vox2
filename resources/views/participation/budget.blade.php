<x-app-layout :title="'Orçamento participativo'">
    <div class="dashboard-layout">@include('layouts.app-sidebar')<div class="dashboard-main">@include('layouts.app-topbar')<main class="dashboard-content">
        <section class="welcome-row"><div><span class="kicker">Experimento escolar</span><h1>Orçamento participativo</h1><p>Orçamento disponível: R$ {{ number_format($availableBudget, 2, ',', '.') }} em valores simulados.</p></div></section>
        @if(session('success'))<div class="auth-status">{{ session('success') }}</div>@endif
        @if($errors->has('budget'))<div class="form-errors">{{ $errors->first('budget') }}</div>@endif
        <div class="budget-notice">Os valores são fictícios e não representam recursos financeiros reais da escola.</div>
        <section class="budget-grid">
            @foreach($projects as $project)
                @php $selected=$myVotes->contains($project->id); $cost=(float)$project->estimated_cost; @endphp
                <article class="panel budget-card"><span class="proposal-category">Projeto simuladamente disponível</span><h2>{{ $project->title }}</h2><p>{{ $project->description }}</p><strong class="budget-cost">R$ {{ number_format($cost, 2, ',', '.') }}</strong><div class="budget-votes"><span>{{ $project->votes_count }} voto{{ $project->votes_count === 1 ? '' : 's' }}</span><form method="POST" action="{{ route('budget.vote',$project) }}">@csrf<button class="button {{ $selected ? 'button-ghost' : 'button-primary' }}" type="submit">{{ $selected ? 'Voto registrado' : 'Votar neste projeto' }}</button></form></div></article>
            @endforeach
        </section>
    </main></div></div>
</x-app-layout>
