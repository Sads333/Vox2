<section>
    <header class="profile-section-heading"><span class="kicker">Informações</span><h2>Dados da conta</h2><p>Atualize seu nome e email de acesso.</p></header>
    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">@csrf</form>
    <form method="POST" action="{{ route('profile.update') }}" class="profile-form">
        @csrf @method('PATCH')
        <label>Nome completo<input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"></label>
        @error('name')<span class="field-error">{{ $message }}</span>@enderror
        <label>Email<input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"></label>
        @error('email')<span class="field-error">{{ $message }}</span>@enderror
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <button class="text-link profile-verify" form="send-verification" type="submit">Reenviar confirmação de email</button>
        @endif
        <button class="button button-primary" type="submit">Salvar alterações</button>
    </form>
</section>
