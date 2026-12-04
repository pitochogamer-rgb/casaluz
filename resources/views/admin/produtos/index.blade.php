@extends('layouts.admin')

@section('titulo', 'Produtos')
@section('titulo-pagina', 'Produtos')

@section('conteudo')
<div class="card-panel">
    <div style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;align-items:flex-end">
        <form method="GET" action="{{ route('admin.produtos.index') }}" class="filters" style="grid-template-columns:1.4fr 1fr auto;margin:0;padding:0;border:0;background:transparent">
            <div class="field">
                <label for="q">Pesquisar</label>
                <input type="search" id="q" name="q" value="{{ $pesquisa }}" placeholder="Nome ou marca…">
            </div>
            <div class="field">
                <label for="categoria">Categoria</label>
                <select id="categoria" name="categoria">
                    <option value="">Todas</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected((string) $categoriaId === (string) $categoria->id)>{{ $categoria->nome }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-outline" type="submit">Filtrar</button>
        </form>

        <a href="{{ route('admin.produtos.create') }}" class="btn">+ Novo produto</a>
    </div>
</div>

<div class="table-wrap mt-2">
    <table>
        <thead>
            <tr>
                <th>Imagem</th>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Stock</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produtos as $produto)
                <tr>
                    <td><img class="thumb" src="{{ $produto->imagem }}" alt=""></td>
                    <td>
                        <strong>{{ $produto->nome }}</strong>
                        <div class="small muted">{{ $produto->marca ?: '—' }}</div>
                    </td>
                    <td class="small">{{ $produto->categoria->nome ?? '—' }}</td>
                    <td>{{ number_format($produto->preco, 2, ',', '.') }} €</td>
                    <td>
                        @if ($produto->stock < 1)
                            <span class="badge badge-red" style="position:static">0</span>
                        @elseif ($produto->stock <= 3)
                            <span class="badge badge-amber" style="position:static">{{ $produto->stock }}</span>
                        @else
                            {{ $produto->stock }}
                        @endif
                    </td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('produtos.show', $produto) }}" class="btn btn-outline btn-sm" target="_blank">Ver</a>
                            <a href="{{ route('admin.produtos.edit', $produto) }}" class="btn btn-outline btn-sm">Editar</a>
                            <form method="POST" action="{{ route('admin.produtos.destroy', $produto) }}" onsubmit="return confirm('Eliminar o produto «{{ $produto->nome }}»?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="center muted">Sem produtos para mostrar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('partials.paginacao', ['paginator' => $produtos])
@endsection
