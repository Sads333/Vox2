<section>
    <header class="profile-section-heading"><span class="kicker danger-kicker">Zona de risco</span><h2>Excluir conta</h2><p>Esta ação removerá permanentemente a conta e seus dados associados.</p></header>
    <form method="POST" action="{{ route('profile.destroy') }}" class="profile-form" onsubmit="return confirm('Tem certeza de que deseja excluir sua conta permanentemente?');">
        @csrf @method('DELETE')
        <label>Confirme sua senha<input id="delete_password" name="password" type="password" required autocomplete="current-password"></label>
        @error('password', 'userDeletion')<span class="field-error">{{ $message }}</span>@enderror
        <button class="button danger-button" type="submit">Excluir minha conta</button>
    </form>
</section>
