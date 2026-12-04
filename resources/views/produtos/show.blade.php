@extends('layouts.publico')

@section('titulo', $produto->nome.' · CasaLuz')

@section('conteudo')
<div class="breadcrumb">
    <a href="{{ route('home') }}">Início</a> <span>›</span>
    <a href="{{ route('produtos.index') }}">Produtos</a> <span>›</span>
    <a href="{{ route('categorias.show', $produto->categoria) }}">{{ $produto->categoria->nome }}</a> <span>›</span>
    <span>{{ $produto->nome }}</span>
</div>

<div class="product-detail">
    <div>
        <div class="product-image">
            <img src="{{ $produto->imagem }}" alt="{{ $produto->nome }}">
        </div>
    </div>

    <div>
        <span class="card-cat">{{ $produto->categoria->nome }}</span>
        <h1 class="mt-1">{{ $produto->nome }}</h1>
        <p class="muted">{{ $produto->descricao_curta }}</p>

        <div class="buy-box">
            <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap">
                <span class="price">{{ number_format($produto->preco, 2, ',', '.') }} €</span>
                @if ($produto->stock > 0)
                    <span class="stock stock-in">● Em stock ({{ $produto->stock }} unidade{{ $produto->stock === 1 ? '' : 's' }})</span>
                @else
                    <span class="stock stock-out">● Esgotado</span>
                @endif
            </div>
            <p class="small muted mt-1">IVA incluído · Portes calculados na encomenda · Devolução em 14 dias.</p>

            @auth
                @if (auth()->user()->isAdmin())
                    <div class="alert alert-info mt-2">
                        Sessão de administrador: a compra está reservada a clientes.
                        <a href="{{ route('admin.produtos.edit', $produto) }}">Editar produto</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('carrinho.adicionar', $produto) }}" class="buy-form">
                        @csrf
                        <div class="field">
                            <label for="quantidade">Qtd.</label>
                            <input type="number" id="quantidade" name="quantidade" value="1" min="1" max="{{ max($produto->stock, 1) }}">
                        </div>
                        <button class="btn" type="submit" @disabled($produto->stock < 1)>Adicionar ao carrinho</button>
                        <a href="{{ route('carrinho.index') }}" class="btn btn-outline">Ver carrinho</a>
                    </form>
                @endif
            @else
                <div class="mt-2">
                    <a href="{{ route('login') }}" class="btn">Entrar para comprar</a>
                    <a href="{{ route('register') }}" class="btn btn-outline">Criar conta</a>
                </div>
            @endauth
        </div>

        <dl class="specs">
            @if ($produto->marca)
                <div><dt>Marca</dt><dd>{{ $produto->marca }}</dd></div>
            @endif
            @if ($produto->potencia_w)
                <div><dt>Potência</dt><dd>{{ $produto->potencia_w }} W</dd></div>
            @endif
            @if ($produto->temperatura_cor_k)
                <div><dt>Temperatura de cor</dt><dd>{{ $produto->temperatura_cor_k }} K</dd></div>
            @endif
            @if ($produto->casquilho)
                <div><dt>Casquilho</dt><dd>{{ $produto->casquilho }}</dd></div>
            @endif
            @if ($produto->voltagem)
                <div><dt>Voltagem</dt><dd>{{ $produto->voltagem }}</dd></div>
            @endif
            <div><dt>Categoria</dt><dd>{{ $produto->categoria->nome }}</dd></div>
        </dl>

        <h3 class="mt-2">Descrição</h3>
        <p>{{ $produto->descricao }}</p>
    </div>
</div>

@if ($relacionados->isNotEmpty())
    <section class="section">
        <div class="section-head">
            <div>
                <h2>Também em {{ $produto->categoria->nome }}</h2>
                <p class="muted mt-0">Outros artigos da mesma categoria.</p>
            </div>
            <a href="{{ route('categorias.show', $produto->categoria) }}" class="btn btn-outline btn-sm">Ver categoria</a>
        </div>
        <div class="grid grid-4">
            @foreach ($relacionados as $relacionado)
                @include('partials.produto-card', ['produto' => $relacionado])
            @endforeach
        </div>
    </section>
@endif
@endsection
