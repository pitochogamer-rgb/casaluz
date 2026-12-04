@extends('layouts.publico')

@section('titulo', 'Acesso negado · CasaLuz')

@section('conteudo')
<div class="empty" style="padding:3.5rem 1.5rem">
    <div style="font-size:2.5rem">🔒</div>
    <h1 class="mt-2">Acesso negado</h1>
    <p>{{ $exception->getMessage() ?: 'Não tem permissões para aceder a esta área.' }}</p>
    <div style="display:flex;gap:.6rem;justify-content:center;flex-wrap:wrap">
        <a href="{{ route('home') }}" class="btn">Voltar ao início</a>
        @guest
            <a href="{{ route('login') }}" class="btn btn-outline">Entrar com outra conta</a>
        @endguest
    </div>
</div>
@endsection
