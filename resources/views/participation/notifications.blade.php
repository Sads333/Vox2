<x-app-layout :title="'Notificações'">
    <div class="dashboard-layout">@include('layouts.app-sidebar')<div class="dashboard-main">@include('layouts.app-topbar')<main class="dashboard-content">
        <section class="welcome-row"><div><span class="kicker">Central interna</span><h1>Notificações</h1></div><form method="POST" action="{{ route('notifications.readAll') }}">@csrf @method('PATCH')<button class="button button-ghost" type="submit">Marcar todas como lidas</button></form></section>
        @if(session('success'))<div class="auth-status">{{ session('success') }}</div>@endif
        <section class="panel notification-list">
            @forelse($notifications as $notification)
                <article class="proposal-row"><div><h3>{{ $notification->data['title'] ?? 'Nova atualização' }}</h3><p>{{ $notification->data['message'] ?? 'Há uma nova atividade para você.' }}</p>@if(!empty($notification->data['proposal_id']))<a class="notification-proposal-link" href="{{ route('proposals.show', $notification->data['proposal_id']) }}">Ver proposta →</a>@endif</div>@if($notification->read_at===null)<form method="POST" action="{{ route('notifications.read',$notification->id) }}">@csrf @method('PATCH')<button class="button button-ghost" type="submit">Marcar lida</button></form>@else<span class="proposal-status">Lida</span>@endif</article>
            @empty
                <div class="empty-state"><h3>Nenhuma notificação</h3><p>Novas atualizações aparecerão aqui.</p></div>
            @endforelse
            <div class="pagination-wrap">{{ $notifications->links() }}</div>
        </section>
    </main></div></div>
</x-app-layout>
