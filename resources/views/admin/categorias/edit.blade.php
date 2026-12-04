@extends('layouts.admin')

@section('titulo', 'Editar categoria')
@section('titulo-pagina', 'Editar: '.$categoria->nome)

@section('conteudo')
<div class="card-panel">
    <form method="POST" action="{{ route('admin.categorias.update', $categoria) }}">
        @csrf
        @method('PUT')

        @include('admin.categorias._form', ['categoria' => $categoria])

        <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-top:1.2rem">
            <button class="btn" type="submit">Guardar alterações</button>
            <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline">Cancelar</a>
            <a href="{{ route('categorias.show', $categoria) }}" class="btn btn-outline" target="_blank">Ver na loja</a>
        </div>
    </form>
</div>
@endsection
