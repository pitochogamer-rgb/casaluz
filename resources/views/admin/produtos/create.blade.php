@extends('layouts.admin')

@section('titulo', 'Novo produto')
@section('titulo-pagina', 'Novo produto')

@section('conteudo')
<div class="card-panel">
    <form method="POST" action="{{ route('admin.produtos.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.produtos._form', ['produto' => null])

        <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-top:1.2rem">
            <button class="btn" type="submit">Guardar produto</button>
            <a href="{{ route('admin.produtos.index') }}" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>
@endsection
