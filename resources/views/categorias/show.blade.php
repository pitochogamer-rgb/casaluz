@extends('layouts.publico')

@section('titulo', $categoria->nome.' · CasaLuz')

@section('conteudo')
<div class="breadcrumb">
    <a href="{{ route('home') }}">Início</a> <span>›</span>
    <a href="{{ route('categorias.index') }}">Categorias</a> <span>›</span>
    <span>{{ $categoria->nome }}</span>
</div>

<div class="page-head">
    <div>
        <h1>{{ $categoria->icone }} {{ $categoria->nome }}</h1>
        <p class="muted">{{ $categoria->descricao ?: 'Produtos desta categoria.' }}</p>
    </div>
    <span class="small muted">{{ $produtos->total() }} produto{{ $produtos->total() === 1 ? '' : 's' }}</span>
</div>

<form method="GET" action="{{ route('categorias.show', $categoria) }}" class="filters" style="grid-template-columns:1fr 1fr auto">
    <div class="field">
        <label for="ordenar">Ordenar por</label>
        <select id="ordenar" name="ordenar" onchange="this.form.submit()">
            <option value="recentes" @selected($ordenar === 'recentes')>Mais recentes</option>
            <option value="preco_asc" @selected($ordenar === 'preco_asc')>Preço: mais baixo primeiro</option>
            <option value="preco_desc" @selected($ordenar === 'preco_desc')>Preço: mais alto primeiro</option>
            <option value="nome_asc" @selected($ordenar === 'nome_asc')>Nome: A → Z</option>
            <option value="nome_desc" @selected($ordenar === 'nome_desc')>Nome: Z → A</option>
        </select>
    </div>
    <div class="field">
        <label>Atalho</label>
        <a href="{{ route('produtos.index', ['categoria' => $categoria->slug]) }}" class="btn btn-outline">Ver com filtros</a>
    </div>
    <button class="btn" type="submit">Aplicar</button>
</form>

@if ($produtos->isEmpty())
    <div class="empty">
        <h3>Ainda não há produtos nesta categoria</h3>
        <p>Volte em breve ou consulte o catálogo completo.</p>
        <a href="{{ route('produtos.index') }}" class="btn">Ver catálogo</a>
    </div>
@else
    <div class="grid grid-3">
        @foreach ($produtos as $produto)
            @include('partials.produto-card', ['produto' => $produto])
        @endforeach
    </div>

    @include('partials.paginacao', ['paginator' => $produtos])
@endif
@endsection
