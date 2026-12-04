<x-guest-layout>
    <h1 style="font-size:1.4rem;margin-bottom:.2rem">Criar conta</h1>
    <p class="small muted" style="margin-bottom:1.2rem">Registe-se para comprar e acompanhar as suas encomendas.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field">
            <label for="name">Nome</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="field mt-2">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="field mt-2">
            <label for="password">Palavra-passe</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">
            <span class="form-help">Mínimo de 8 caracteres.</span>
            @error('password') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="field mt-2">
            <label for="password_confirmation">Confirmar palavra-passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            @error('password_confirmation') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <button class="btn btn-block mt-3" type="submit">Registar</button>

        <div class="center mt-2">
            <a class="small muted" href="{{ route('login') }}" style="text-decoration:underline">Já tem conta? Entrar</a>
        </div>
    </form>
</x-guest-layout>
