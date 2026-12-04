@extends('layouts.publico')

@section('titulo', 'Produtos · CasaLuz')

@section('conteudo')
<div class="breadcrumb">
    <a href="{{ route('home') }}">Início</a> <span>›</span> <span>Produtos</span>
</div>

<div class="page-head">
    <div>
        <h1>Catálogo de produtos</h1>
        <p class="muted">{{ $produtos->total() }} produto{{ $produtos->total() === 1 ? '' : 's' }} encontrado{{ $produtos->total() === 1 ? '' : 's' }}.</p>
    </div>
    <div class="small muted">A mostrar {{ $produtos->count() }} de {{ $produtos->total() }}</div>
</div>

<form method="GET" action="{{ route('produtos.index') }}" class="filters">
    <div class="field">
        <label for="q">Pesquisar</label>
        <input type="search" id="q" name="q" value="{{ $pesquisa }}" placeholder="Nome, marca ou descrição…">
    </div>

    <div class="field">
        <label for="categoria">Categoria</label>
        <select id="categoria" name="categoria">
            <option value="">Todas as categorias</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->slug }}" @selected($categoriaSlug === $categoria->slug)>
                    {{ $categoria->nome }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="ordenar">Ordenar por</label>
        <select id="ordenar" name="ordenar">
            <option value="recentes" @selected($ordenar === 'recentes')>Mais recentes</option>
            <option value="preco_asc" @selected($ordenar === 'preco_asc')>Preço: mais baixo primeiro</option>
            <option value="preco_desc" @selected($ordenar === 'preco_desc')>Preço: mais alto primeiro</option>
            <option value="nome_asc" @selected($ordenar === 'nome_asc')>Nome: A → Z</option>
            <option value="nome_desc" @selected($ordenar === 'nome_desc')>Nome: Z → A</option>
        </select>
    </div>

    <button class="btn" type="submit">Aplicar</button>
</form>

<div class="filters" style="display:block;padding:.7rem 1rem;margin-top:-.6rem">
    <div class="small" style="display:flex;gap:.6rem;align-items:center;flex-wrap:wrap">
        <strong>Ordenação rápida:</strong>
        <a class="btn btn-outline btn-sm" href="{{ request()->fullUrlWithQuery(['ordenar' => 'preco_asc']) }}">↑ Preço</a>
        <a class="btn btn-outline btn-sm" href="{{ request()->fullUrlWithQuery(['ordenar' => 'preco_desc']) }}">↓ Preço</a>
        <a class="btn btn-outline btn-sm" href="{{ request()->fullUrlWithQuery(['ordenar' => 'nome_asc']) }}">↑ Nome</a>
        <a class="btn btn-outline btn-sm" href="{{ request()->fullUrlWithQuery(['ordenar' => 'nome_desc']) }}">↓ Nome</a>
        @if ($pesquisa || $categoriaSlug)
            <a class="btn btn-outline btn-sm" href="{{ route('produtos.index') }}">Limpar filtros</a>
        @endif
    </div>
</div>

@if ($produtos->isEmpty())
    <div class="empty">
        <h3>Sem resultados</h3>
        <p>Não encontrámos produtos para os critérios escolhidos. Experimente outra pesquisa ou categoria.</p>
        <a href="{{ route('produtos.index') }}" class="btn">Ver todos os produtos</a>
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
