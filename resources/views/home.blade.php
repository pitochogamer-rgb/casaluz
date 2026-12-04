@extends('layouts.publico')

@section('titulo', 'CasaLuz — Iluminação e tomadas para a sua casa')

@section('hero')
<section class="hero">
    <div class="container">
        <div>
            <h1>Luz certa, casa <em>segura</em>.</h1>
            <p>
                Lâmpadas LED, focos, plafonds, tomadas e domótica.
                Tudo o que precisa para iluminar e modernizar a sua casa.
            </p>
            <div class="hero-actions">
                <a href="{{ route('produtos.index') }}" class="btn">Ver catálogo</a>
                <a href="{{ route('categorias.index') }}" class="btn btn-ghost-light">Explorar categorias</a>
            </div>

            <div class="hero-stats">
                <div><strong>{{ $totalProdutos }}</strong><span>Referências em stock</span></div>
                <div><strong>24/48h</strong><span>Entrega em Portugal</span></div>
                <div><strong>2 anos</strong><span>Garantia em toda a gama</span></div>
            </div>
        </div>

        @if ($destaques->isNotEmpty())
            @php $primeiro = $destaques->first(); @endphp
            <div class="hero-card">
                <img src="{{ $primeiro->imagem }}" alt="{{ $primeiro->nome }}">
                <div class="meta">
                    <span class="tag">{{ $primeiro->categoria->nome ?? 'Destaque' }}</span>
                    <h3>{{ $primeiro->nome }}</h3>
                    <span class="price">{{ number_format($primeiro->preco, 2, ',', '.') }} €</span>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@section('conteudo')
<section>
    <div class="section-head">
        <div>
            <h2>Categorias</h2>
            <p class="muted mt-0">Tudo o que precisa para iluminar e modernizar a casa.</p>
        </div>
        <a href="{{ route('categorias.index') }}" class="btn btn-outline btn-sm">Ver todas</a>
    </div>

    <div class="grid grid-3">
        @foreach ($categorias as $categoria)
            <a href="{{ route('categorias.show', $categoria) }}" class="cat-card">
                <span class="icone">{{ $categoria->icone ?: '⚡' }}</span>
                <div>
                    <strong>{{ $categoria->nome }}</strong>
                    <span>{{ $categoria->produtos_count }} produto{{ $categoria->produtos_count === 1 ? '' : 's' }}</span>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section class="section">
    <div class="section-head">
        <div>
            <h2>Novidades na loja</h2>
            <p class="muted mt-0">As últimas referências a entrar no catálogo.</p>
        </div>
        <a href="{{ route('produtos.index') }}" class="btn btn-outline btn-sm">Ver catálogo completo</a>
    </div>

    <div class="grid grid-4">
        @foreach ($novidades as $produto)
            @include('partials.produto-card', ['produto' => $produto])
        @endforeach
    </div>
</section>

@if ($destaques->count() > 1)
    <section class="section">
        <div class="section-head">
            <h2>Sugestões do dia</h2>
        </div>
        <div class="grid grid-3">
            @foreach ($destaques as $produto)
                @include('partials.produto-card', ['produto' => $produto])
            @endforeach
        </div>
    </section>
@endif
@endsection
