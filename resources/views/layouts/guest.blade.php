<!DOCTYPE html>
<html lang="pt">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CasaLuz') }} · Área de cliente</title>

        <link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml">
        <link rel="stylesheet" href="{{ asset('css/loja.css') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body style="background:var(--navy)">
        <div style="min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:2rem 1rem">

            <a href="{{ route('home') }}" class="brand" style="color:#fff;font-size:1.5rem;margin-bottom:.4rem">
                <span class="bulb">💡</span> Casa<span>Luz</span>
            </a>
            <p class="small" style="color:#a9bbd0;margin:0 0 1.4rem">{{ config('casaluz.slogan') }}</p>

            <div style="width:100%;max-width:430px;background:#fff;border-radius:18px;padding:1.7rem;box-shadow:0 20px 40px rgba(0,0,0,.25)">
                {{ $slot }}
            </div>

            <a href="{{ route('home') }}" class="small" style="color:#a9bbd0;margin-top:1.4rem">← Voltar à loja</a>
        </div>
    </body>
</html>
