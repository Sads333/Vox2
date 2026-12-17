<x-app-layout title="Categorias">
    <div class="dashboard-layout">
        @include('layouts.app-sidebar')
        <div class="dashboard-main">
            @include('layouts.app-topbar')
            <main class="dashboard-content">
                <section class="welcome-row"><div><span class="kicker">Painel administrativo</span><h1>Categorias</h1></div></section>
                @if(session('success'))<div class="auth-status">{{ session('success') }}</div>@endif
                <section class="dashboard-grid lower-grid">
                    <article class="panel">
                        <div class="panel-heading"><div><span class="kicker">Cadastrar</span><h2>Nova categoria</h2></div></div>
                        <form method="POST" action="{{ route('admin.categories.store') }}" class="category-form">
                            @csrf
                            <label>Nome<input name="name" required maxlength="80" placeholder="Ex.: Biblioteca"></label>
                            <label>Descrição<textarea name="description" maxlength="300" placeholder="Descrição opcional"></textarea></label>
                            <button class="button button-primary" type="submit">Criar categoria</button>
                        </form>
                    </article>
                    <article class="panel">
                        <div class="panel-heading"><div><span class="kicker">Ativas</span><h2>Categorias cadastradas</h2></div></div>
                        @foreach($categories as $category)
                            <div class="proposal-row"><div><h3>{{ $category->name }}</h3><p>{{ $category->description ?? 'Sem descrição.' }}</p></div><span class="proposal-status">{{ $category->active ? 'Ativa' : 'Inativa' }}</span></div>
                        @endforeach
                    </article>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
