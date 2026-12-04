@extends('layouts.publico')

@section('titulo', 'Encomenda #'.$encomenda->id.' · CasaLuz')

@section('conteudo')
<div class="breadcrumb">
    <a href="{{ route('home') }}">Início</a> <span>›</span>
    <a href="{{ route('encomendas.index') }}">Minhas encomendas</a> <span>›</span>
    <span>#{{ $encomenda->id }}</span>
</div>

<div class="page-head">
    <div>
        <h1>Encomenda #{{ $encomenda->id }}</h1>
        <p class="muted">Registada a {{ $encomenda->created_at->format('d/m/Y \à\s H:i') }}</p>
    </div>
    <span class="pill pill-{{ $encomenda->estado }}">{{ $encomenda->estado }}</span>
</div>

<div class="cart-layout">
    <div class="card-panel">
        <h3>Artigos</h3>

        <div class="table-wrap" style="border:0">
            <table>
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Qtd.</th>
                        <th>Preço</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($encomenda->itens as $item)
                        <tr>
                            <td>
                                @if ($item->produto)
                                    <a href="{{ route('produtos.show', $item->produto) }}">{{ $item->produto->nome }}</a>
                                @else
                                    Produto removido
                                @endif
                            </td>
                            <td>{{ $item->quantidade }}</td>
                            <td>{{ number_format($item->preco_unitario, 2, ',', '.') }} €</td>
                            <td>{{ number_format($item->subtotal, 2, ',', '.') }} €</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="summary-total">
            <span>Total</span>
            <span>{{ number_format($encomenda->total, 2, ',', '.') }} €</span>
        </div>
    </div>

    <aside class="summary">
        <h3>Entrega</h3>
        <div class="summary-line"><span>Cliente</span><span>{{ $encomenda->user->name }}</span></div>
        <div class="summary-line"><span>Email</span><span>{{ $encomenda->user->email }}</span></div>
        <div class="summary-line"><span>Morada</span><span>{{ $encomenda->morada }}</span></div>
        @if ($encomenda->telefone)
            <div class="summary-line"><span>Telefone</span><span>{{ $encomenda->telefone }}</span></div>
        @endif
        <div class="summary-line"><span>Artigos</span><span>{{ $encomenda->quantidade_total }}</span></div>

        <a href="{{ route('encomendas.index') }}" class="btn btn-outline btn-block mt-2">Voltar às encomendas</a>
        <a href="{{ route('produtos.index') }}" class="btn btn-block mt-1">Continuar a comprar</a>
    </aside>
</div>
@endsection
