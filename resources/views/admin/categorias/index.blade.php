@extends('layouts.admin')

@section('titulo', 'Categorias')
@section('titulo-pagina', 'Categorias')

@section('conteudo')
<div style="display:flex;justify-content:flex-end;margin-bottom:1rem">
    <a href="{{ route('admin.categorias.create') }}" class="btn">+ Nova categoria</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Ícone</th>
                <th>Nome</th>
                <th>Slug</th>
                <th>Produtos</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categorias as $categoria)
                <tr>
                    <td style="font-size:1.2rem">{{ $categoria->icone ?: '⚡' }}</td>
                    <td>
                        <strong>{{ $categoria->nome }}</strong>
                        @if ($categoria->descricao)
                            <div class="small muted">{{ \Illuminate\Support\Str::limit($categoria->descricao, 60) }}</div>
                        @endif
                    </td>
                    <td class="small muted">{{ $categoria->slug }}</td>
                    <td>{{ $categoria->produtos_count }}</td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('categorias.show', $categoria) }}" class="btn btn-outline btn-sm" target="_blank">Ver</a>
                            <a href="{{ route('admin.categorias.edit', $categoria) }}" class="btn btn-outline btn-sm">Editar</a>
                            <form method="POST" action="{{ route('admin.categorias.destroy', $categoria) }}" onsubmit="return confirm('Eliminar a categoria «{{ $categoria->nome }}»?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="center muted">Ainda não existem categorias.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
