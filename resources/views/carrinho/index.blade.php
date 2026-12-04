@extends('layouts.publico')

@section('titulo', 'Carrinho · CasaLuz')

@section('conteudo')
<div class="breadcrumb">
    <a href="{{ route('home') }}">Início</a> <span>›</span> <span>Carrinho</span>
</div>

<div class="page-head">
    <div>
        <h1>Carrinho</h1>
        <p class="muted">Reveja os artigos antes de finalizar a encomenda.</p>
    </div>
</div>

@if (empty($itens))
    <div class="empty">
        <h3>O carrinho está vazio</h3>
        <p>Ainda não adicionou nenhum produto. Veja o catálogo e escolha o que precisa.</p>
        <a href="{{ route('produtos.index') }}" class="btn">Ir ao catálogo</a>
    </div>
@else
    <div class="cart-layout">
        <div class="card-panel">
            <h3>Artigos ({{ count($itens) }})</h3>

            @foreach ($itens as $item)
                <div class="cart-row">
                    <a href="{{ route('produtos.show', $item['produto']) }}">
                        <img src="{{ $item['produto']->imagem }}" alt="{{ $item['produto']->nome }}">
                    </a>

                    <div>
                        <a href="{{ route('produtos.show', $item['produto']) }}"><strong>{{ $item['produto']->nome }}</strong></a>
                        <div class="small muted">{{ $item['produto']->categoria->nome ?? '' }}</div>
                        <div class="small">{{ number_format($item['produto']->preco, 2, ',', '.') }} € / unidade</div>
                    </div>

                    @auth
                        <form method="POST" action="{{ route('carrinho.atualizar', $item['produto']) }}" class="qty-form">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantidade" value="{{ $item['quantidade'] }}" min="1" max="{{ max($item['produto']->stock, 1) }}">
                            <button class="btn btn-outline btn-sm" type="submit">Atualizar</button>
                        </form>
                    @else
                        <span class="small muted">× {{ $item['quantidade'] }}</span>
                    @endauth

                    <strong>{{ number_format($item['subtotal'], 2, ',', '.') }} €</strong>

                    @auth
                        <form method="POST" action="{{ route('carrinho.remover', $item['produto']) }}" class="inline-form">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline btn-sm" type="submit">Remover</button>
                        </form>
                    @else
                        <span></span>
                    @endauth
                </div>
            @endforeach

            @auth
                <form method="POST" action="{{ route('carrinho.limpar') }}" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline btn-sm" type="submit">Esvaziar carrinho</button>
                </form>
            @endauth
        </div>

        <aside class="summary">
            <h3>Resumo</h3>
            <div class="summary-line"><span>Subtotal</span><span>{{ number_format($total, 2, ',', '.') }} €</span></div>
            <div class="summary-line">
                <span>Portes</span>
                <span>{{ $total >= 50 ? 'Grátis' : '4,90 €' }}</span>
            </div>
            <div class="summary-total">
                <span>Total</span>
                <span>{{ number_format($total >= 50 ? $total : $total + 4.90, 2, ',', '.') }} €</span>
            </div>

            @auth
                @if (auth()->user()->isAdmin())
                    <div class="alert alert-info mt-2">A sua conta é de administrador, pelo que não pode finalizar compras.</div>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-block mt-1">Ir para a administração</a>
                @else
                    <a href="{{ route('checkout.create') }}" class="btn btn-block mt-2">Finalizar encomenda</a>
                @endif
            @else
                <div class="alert alert-info mt-2">Precisa de iniciar sessão para finalizar a compra.</div>
                <a href="{{ route('login') }}" class="btn btn-block">Entrar</a>
                <a href="{{ route('register') }}" class="btn btn-outline btn-block mt-1">Criar conta</a>
            @endauth

            <a href="{{ route('produtos.index') }}" class="btn btn-outline btn-block mt-1">Continuar a comprar</a>
        </aside>
    </div>
@endif
@endsection
