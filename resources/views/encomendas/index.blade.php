@extends('layouts.publico')

@section('titulo', 'Minhas encomendas · CasaLuz')

@section('conteudo')
<div class="page-head">
    <div>
        <h1>Minhas encomendas</h1>
        <p class="muted">Histórico de compras efetuadas com a conta {{ auth()->user()->email }}.</p>
    </div>
    <a href="{{ route('produtos.index') }}" class="btn btn-outline btn-sm">Continuar a comprar</a>
</div>

@if ($encomendas->isEmpty())
    <div class="empty">
        <h3>Ainda não tem encomendas</h3>
        <p>Quando finalizar uma compra, ela aparece aqui com todos os detalhes.</p>
        <a href="{{ route('produtos.index') }}" class="btn">Ver catálogo</a>
    </div>
@else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Encomenda</th>
                    <th>Data</th>
                    <th>Artigos</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($encomendas as $encomenda)
                    <tr>
                        <td><strong>#{{ $encomenda->id }}</strong></td>
                        <td>{{ $encomenda->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $encomenda->itens_count }}</td>
                        <td><strong>{{ number_format($encomenda->total, 2, ',', '.') }} €</strong></td>
                        <td><span class="pill pill-{{ $encomenda->estado }}">{{ $encomenda->estado }}</span></td>
                        <td><a href="{{ route('encomendas.show', $encomenda) }}" class="btn btn-outline btn-sm">Detalhes</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @include('partials.paginacao', ['paginator' => $encomendas])
@endif
@endsection
