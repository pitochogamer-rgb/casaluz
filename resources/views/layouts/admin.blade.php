<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Administração') · CasaLuz</title>
    <link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/loja.css') }}">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="{{ route('home') }}" class="brand"><span class="bulb">💡</span> Casa<span>Luz</span></a>

        <div class="label">Gestão</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Painel</a>
        <a href="{{ route('admin.produtos.index') }}" class="{{ request()->routeIs('admin.produtos.*') ? 'active' : '' }}">Produtos</a>
        <a href="{{ route('admin.categorias.index') }}" class="{{ request()->routeIs('admin.categorias.*') ? 'active' : '' }}">Categorias</a>

        <div class="label">Loja</div>
        <a href="{{ route('home') }}">Ver loja</a>
        <a href="{{ route('produtos.index') }}">Catálogo público</a>
    </aside>

    <div class="admin-main">
        <div class="admin-top">
            <h1>@yield('titulo-pagina', 'Painel')</h1>
            <div class="user-menu">
                <span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                <div class="small">
                    <strong>{{ auth()->user()->name }}</strong><br>
                    <span class="muted">Administrador</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="inline-form">
                    @csrf
                    <button class="btn btn-outline btn-sm" type="submit">Sair</button>
                </form>
            </div>
        </div>

        @include('partials.alerts')
        <div id="conteudo">
            @yield('conteudo')
        </div>
    </div>
</div>
</body>
</html>
