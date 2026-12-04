@extends('layouts.admin')

@section('titulo', 'Editar produto')
@section('titulo-pagina', 'Editar: '.$produto->nome)

@section('conteudo')
<div class="card-panel">
    <form method="POST" action="{{ route('admin.produtos.update', $produto) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.produtos._form', ['produto' => $produto])

        <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-top:1.2rem">
            <button class="btn" type="submit">Guardar alterações</button>
            <a href="{{ route('admin.produtos.index') }}" class="btn btn-outline">Cancelar</a>
            <a href="{{ route('produtos.show', $produto) }}" class="btn btn-outline" target="_blank">Ver na loja</a>
        </div>
    </form>
</div>
@endsection
