@extends('layouts.admin')

@section('titulo', 'Painel')
@section('titulo-pagina', 'Painel de administração')

@section('conteudo')
<div class="stat-grid">
    <div class="stat"><span>Produtos</span><strong>{{ $totais['produtos'] }}</strong></div>
    <div class="stat"><span>Categorias</span><strong>{{ $totais['categorias'] }}</strong></div>
    <div class="stat"><span>Encomendas</span><strong>{{ $totais['encomendas'] }}</strong></div>
    <div class="stat"><span>Utilizadores</span><strong>{{ $totais['utilizadores'] }}</strong></div>
</div>

<div class="grid grid-2">
    <div class="card-panel">
        <div class="section-head">
            <h3>Últimas encomendas</h3>
            <span class="small muted">{{ $totais['encomendas'] }} no total</span>
        </div>

        @if ($ultimasEncomendas->isEmpty())
            <p class="muted small">Ainda não existem encomendas registadas.</p>
        @else
            <div class="table-wrap" style="border:0">
                <table>
                    <thead>
                        <tr><th>#</th><th>Cliente</th><th>Total</th><th>Estado</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($ultimasEncomendas as $encomenda)
                            <tr>
                                <td>#{{ $encomenda->id }}</td>
                                <td>{{ $encomenda->user->name ?? '—' }}</td>
                                <td>{{ number_format($encomenda->total, 2, ',', '.') }} €</td>
                                <td><span class="pill pill-{{ $encomenda->estado }}">{{ $encomenda->estado }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card-panel">
        <div class="section-head">
            <h3>Stock baixo</h3>
            <span class="small muted">{{ $totais['stock_baixo'] }} produto(s)</span>
        </div>

        @if ($stockBaixo->isEmpty())
            <p class="muted small">Todos os produtos têm stock saudável.</p>
        @else
            <div class="table-wrap" style="border:0">
                <table>
                    <thead>
                        <tr><th>Produto</th><th>Categoria</th><th>Stock</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($stockBaixo as $produto)
                            <tr>
                                <td>{{ \Illuminate\Support\Str::limit($produto->nome, 32) }}</td>
                                <td class="small muted">{{ $produto->categoria->nome ?? '—' }}</td>
                                <td><strong>{{ $produto->stock }}</strong></td>
                                <td><a href="{{ route('admin.produtos.edit', $produto) }}" class="btn btn-outline btn-sm">Editar</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<div class="card-panel mt-3">
    <h3>Ações rápidas</h3>
    <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-top:.6rem">
        <a href="{{ route('admin.produtos.create') }}" class="btn btn-sm">+ Novo produto</a>
        <a href="{{ route('admin.categorias.create') }}" class="btn btn-dark btn-sm">+ Nova categoria</a>
        <a href="{{ route('admin.produtos.index') }}" class="btn btn-outline btn-sm">Gerir produtos</a>
        <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline btn-sm">Gerir categorias</a>
    </div>
</div>
@endsection
