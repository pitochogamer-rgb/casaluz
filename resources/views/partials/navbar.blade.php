<div class="topbar">
    <div class="container">
        <span>🚚 Entrega em 24/48h em Portugal continental · Envio grátis acima de 50 €</span>
        <span>{{ config('casaluz.horario') }}</span>
    </div>
</div>

<header class="site-header">
    <div class="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="brand">
                <span class="bulb">💡</span> Casa<span>Luz</span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Início</a>
                <a href="{{ route('produtos.index') }}" class="{{ request()->routeIs('produtos.*') ? 'active' : '' }}">Produtos</a>
                <a href="{{ route('categorias.index') }}" class="{{ request()->routeIs('categorias.*') ? 'active' : '' }}">Categorias</a>
                <a href="{{ route('contactos.index') }}" class="{{ request()->routeIs('contactos.*') ? 'active' : '' }}">Contactos</a>
            </nav>

            <form class="nav-search" method="GET" action="{{ route('produtos.index') }}" role="search">
                <input type="search" name="q" value="{{ request()->routeIs('produtos.index') ? request('q') : '' }}"
                       placeholder="Procurar lâmpada, tomada…" aria-label="Pesquisar produtos">
                <button type="submit" aria-label="Pesquisar">🔍</button>
            </form>

            <div class="nav-actions">
                <a href="{{ route('carrinho.index') }}" class="cart-link">
                    🛒 Carrinho
                    @php $totalCarrinho = array_sum(session('carrinho', [])); @endphp
                    <span class="cart-count">{{ $totalCarrinho }}</span>
                </a>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-ghost-light btn-sm">Entrar</a>
                    <a href="{{ route('register') }}" class="btn btn-sm">Registar</a>
                @endguest

                @auth
                    <div class="user-menu">
                        <span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                        <div class="small">
                            <strong>{{ auth()->user()->name }}</strong><br>
                            <a href="{{ route('encomendas.index') }}" style="color:#a9bbd0">Encomendas</a> ·
                            <a href="{{ route('profile.edit') }}" style="color:#a9bbd0">Perfil</a>
                        </div>
                    </div>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost-light btn-sm">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn-ghost-light btn-sm">Sair</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</header>
