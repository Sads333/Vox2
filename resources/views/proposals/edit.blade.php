<x-app-layout :title="'Editar proposta'">
    <div class="dashboard-layout">
        @include('layouts.app-sidebar')
        <div class="dashboard-main">
            @include('layouts.app-topbar')
            <main class="dashboard-content">
                <section class="welcome-row"><div><span class="kicker">Edição</span><h1>Editar proposta</h1></div></section>
                @if ($errors->any())<div class="form-errors">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
                <form class="proposal-form" method="POST" action="{{ route('proposals.update',$proposal) }}" enctype="multipart/form-data">@csrf @method('PUT')
                    <div class="form-grid"><label>Categoria<select name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$proposal->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></label><label>Título<input name="title" value="{{ old('title',$proposal->title) }}" maxlength="120" required></label><label class="full">Descrição<textarea name="description" minlength="20" required>{{ old('description',$proposal->description) }}</textarea></label><label class="full">Justificativa<textarea name="justification" minlength="20" required>{{ old('justification',$proposal->justification) }}</textarea></label><label class="full">Benefícios esperados<textarea name="expected_benefits" minlength="20" required>{{ old('expected_benefits',$proposal->expected_benefits) }}</textarea></label><label class="full">Nova imagem<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label><label class="check-field full"><input type="checkbox" name="anonymous" value="1" @checked(old('anonymous',$proposal->anonymous))><span>Publicar anonimamente perante estudantes</span></label></div>
                    <div class="form-actions"><a class="button button-ghost" href="{{ route('proposals.show',$proposal) }}">Cancelar</a><button class="button button-primary" type="submit">Salvar alterações</button></div>
                </form>
            </main>
        </div>
    </div>
</x-app-layout>
