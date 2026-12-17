<x-guest-layout :title="'Entrar'">
    @if (session('status'))
        <div class="auth-status">{{ session('status') }}</div>
    @endif

    <header class="auth-heading">
        <span class="kicker">Bem-vindo de volta</span>
        <h2>Entre na sua conta</h2>
        <p>Acompanhe as propostas e votações da sua escola.</p>
    </header>

    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf

        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nome@escola.com">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <div class="field-label-row">
                <label for="password">Senha</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Esqueci minha senha</a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Sua senha">
            @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <label class="remember-row">
            <input type="checkbox" name="remember">
            <span>Manter conectado neste dispositivo</span>
        </label>

        <button type="submit" class="auth-submit">Entrar <span aria-hidden="true">→</span></button>

        <p class="auth-switch">Ainda não possui conta? <a href="{{ route('register') }}">Criar conta</a></p>
    </form>
</x-guest-layout>
