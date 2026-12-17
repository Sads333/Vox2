<x-app-layout title="Usuários">
    <div class="dashboard-layout">
        @include('layouts.app-sidebar')
        <div class="dashboard-main">
            @include('layouts.app-topbar')
            <main class="dashboard-content">
                <section class="welcome-row"><div><span class="kicker">Painel administrativo</span><h1>Usuários</h1></div></section>
                @if(session('success'))<div class="auth-status">{{ session('success') }}</div>@endif
                <section class="panel">
                    @foreach($users as $user)
                        <article class="proposal-row">
                            <div><h3>{{ $user->name }}</h3><p>{{ $user->email }}</p></div>
                            <form method="POST" action="{{ route('admin.users.role', $user) }}" class="inline-role-form">
                                @csrf @method('PATCH')
                                <select name="role">
                                    <option value="student" @selected($user->role === 'student')>Estudante</option>
                                    <option value="moderator" @selected($user->role === 'moderator')>Moderador</option>
                                    <option value="admin" @selected($user->role === 'admin')>Administrador</option>
                                </select>
                                <button class="button button-primary" type="submit">Salvar</button>
                            </form>
                        </article>
                    @endforeach
                    <div class="pagination-wrap">{{ $users->links() }}</div>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
