<section>
    <header class="profile-section-heading"><span class="kicker">Segurança</span><h2>Alterar senha</h2><p>Use uma senha longa e exclusiva.</p></header>
    <form method="POST" action="{{ route('password.update') }}" class="profile-form">
        @csrf @method('PUT')
        <label>Senha atual<input id="update_password_current_password" name="current_password" type="password" required autocomplete="current-password"></label>
        @error('current_password', 'updatePassword')<span class="field-error">{{ $message }}</span>@enderror
        <label>Nova senha<input id="update_password_password" name="password" type="password" required autocomplete="new-password"></label>
        @error('password', 'updatePassword')<span class="field-error">{{ $message }}</span>@enderror
        <label>Confirmar nova senha<input id="update_password_password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"></label>
        @error('password_confirmation', 'updatePassword')<span class="field-error">{{ $message }}</span>@enderror
        <button class="button button-primary" type="submit">Atualizar senha</button>
    </form>
</section>
