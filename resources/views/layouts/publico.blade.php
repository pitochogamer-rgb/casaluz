<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'CasaLuz — Iluminação e tomadas')</title>
    <meta name="description" content="@yield('descricao', 'Loja online de lâmpadas LED, tomadas e domótica para a sua casa.')">
    <link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/loja.css') }}">
    @stack('estilos')
</head>
<body>
    @include('partials.navbar')

    @yield('hero')

    <main class="page">
        <div class="container">
            @include('partials.alerts')
            @yield('conteudo')
            @include('partials.destaque')
        </div>
    </main>

    @include('partials.footer')
    @stack('scripts')
</body>
</html>
