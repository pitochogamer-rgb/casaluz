<x-guest-layout>
    <h1 style="font-size:1.4rem;margin-bottom:.2rem">Entrar na conta</h1>
    <p class="small muted" style="margin-bottom:1.2rem">Aceda para comprar e consultar as suas encomendas.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if (session('erro'))
        <div class="alert alert-danger">⚠️ <span>{{ session('erro') }}</span></div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="field mt-2">
            <label for="password">Palavra-passe</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            @error('password') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <label for="remember_me" class="small" style="display:flex;align-items:center;gap:.5rem;margin-top:.9rem">
            <input id="remember_me" type="checkbox" name="remember" style="width:auto">
            <span>Manter sessão iniciada</span>
        </label>

        <button class="btn btn-block mt-2" type="submit">Entrar</button>

        <div style="display:flex;justify-content:space-between;gap:.5rem;margin-top:1rem;flex-wrap:wrap">
            @if (Route::has('password.request'))
                <a class="small muted" href="{{ route('password.request') }}" style="text-decoration:underline">Esqueceu-se da palavra-passe?</a>
            @endif
            <a class="small muted" href="{{ route('register') }}" style="text-decoration:underline">Criar conta</a>
        </div>
    </form>

    <div class="alert alert-info mt-3" style="font-size:.82rem">
        <div>
            <strong>Contas de demonstração</strong><br>
            Cliente: cliente@casaluz.pt · password<br>
            Admin: admin@casaluz.pt · password
        </div>
    </div>
</x-guest-layout>
