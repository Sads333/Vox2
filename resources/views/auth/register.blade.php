<x-guest-layout :title="'Criar conta'">
    <header class="auth-heading">
        <span class="kicker">Comece a participar</span>
        <h2>Crie sua conta</h2>
        <p>Use seu email escolar para publicar ideias e votar.</p>
    </header>

    <form method="POST" action="{{ route('register') }}" class="auth-form">
        @csrf

        <div class="field">
            <label for="name">Nome completo</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Seu nome">
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nome@escola.com">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="password">Senha</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Mínimo 8 caracteres">
            @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Confirmar senha</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repita a senha">
        </div>

        <button type="submit" class="auth-submit">Criar minha conta</button>

        <p class="auth-switch">Já possui conta? <a href="{{ route('login') }}">Entrar</a></p>
    </form>
</x-guest-layout>
