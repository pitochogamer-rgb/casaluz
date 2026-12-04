@extends('layouts.admin')

@section('titulo', 'Nova categoria')
@section('titulo-pagina', 'Nova categoria')

@section('conteudo')
<div class="card-panel">
    <form method="POST" action="{{ route('admin.categorias.store') }}">
        @csrf

        @include('admin.categorias._form', ['categoria' => null])

        <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-top:1.2rem">
            <button class="btn" type="submit">Guardar categoria</button>
            <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>
@endsection
