@extends('layouts.publico')

@section('titulo', 'Categorias · CasaLuz')

@section('conteudo')
<div class="breadcrumb">
    <a href="{{ route('home') }}">Início</a> <span>›</span> <span>Categorias</span>
</div>

<div class="page-head">
    <div>
        <h1>Categorias</h1>
        <p class="muted">Escolha a categoria que procura.</p>
    </div>
</div>

<div class="grid grid-3">
    @foreach ($categorias as $categoria)
        <a href="{{ route('categorias.show', $categoria) }}" class="cat-card">
            <span class="icone">{{ $categoria->icone ?: '⚡' }}</span>
            <div>
                <strong>{{ $categoria->nome }}</strong>
                <span>{{ $categoria->produtos_count }} produto{{ $categoria->produtos_count === 1 ? '' : 's' }}</span>
                @if ($categoria->descricao)
                    <p class="small muted mt-1" style="margin-bottom:0">{{ \Illuminate\Support\Str::limit($categoria->descricao, 80) }}</p>
                @endif
            </div>
        </a>
    @endforeach
</div>
@endsection
