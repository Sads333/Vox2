<x-app-layout :title="'Nova proposta'">
    <div class="dashboard-layout">
        @include('layouts.app-sidebar')
        <div class="dashboard-main">
            @include('layouts.app-topbar')
            <main class="dashboard-content">
                <section class="welcome-row">
                    <div><span class="kicker">Participação estudantil</span><h1>Nova proposta</h1><p>Descreva uma melhoria para sua escola.</p></div>
                </section>

                @if ($errors->any())
                    <div class="form-errors"><strong>Confira os campos:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <form class="proposal-form" method="POST" action="{{ route('proposals.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <label>Categoria<select name="category_id" required><option value="">Selecione</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>@endforeach</select></label>
                        <label>Título<input type="text" name="title" value="{{ old('title') }}" minlength="5" maxlength="120" required placeholder="Ex.: Horta escolar comunitária"></label>
                        <label class="full">Descrição<textarea name="description" minlength="20" maxlength="5000" required placeholder="Explique o problema e sua ideia...">{{ old('description') }}</textarea></label>
                        <label class="full">Justificativa<textarea name="justification" minlength="20" maxlength="3000" required placeholder="Por que essa proposta é necessária?">{{ old('justification') }}</textarea></label>
                        <label class="full">Benefícios esperados<textarea name="expected_benefits" minlength="20" maxlength="3000" required placeholder="Quais melhorias espera alcançar?">{{ old('expected_benefits') }}</textarea></label>
                        <label class="full">Imagem opcional<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
                        <label class="check-field full"><input type="checkbox" name="anonymous" value="1" @checked(old('anonymous'))><span>Publicar anonimamente perante estudantes</span></label>
                    </div>
                    <div class="form-actions"><a class="button button-ghost" href="{{ route('dashboard') }}">Cancelar</a><button class="button button-primary" type="submit">Enviar proposta</button></div>
                </form>
            </main>
        </div>
    </div>
</x-app-layout>
