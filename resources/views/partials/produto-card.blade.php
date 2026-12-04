<article class="card">
    <a href="{{ route('produtos.show', $produto) }}" class="card-media">
        <img src="{{ $produto->imagem }}" alt="{{ $produto->nome }}" loading="lazy">
        @if ($produto->stock < 1)
            <span class="badge badge-red">Esgotado</span>
        @elseif ($produto->stock <= 3)
            <span class="badge badge-amber">Últimas unidades</span>
        @endif
    </a>
    <div class="card-body">
        <span class="card-cat">{{ $produto->categoria->nome ?? 'Sem categoria' }}</span>
        <a href="{{ route('produtos.show', $produto) }}" class="card-title">{{ $produto->nome }}</a>
        <p class="card-desc">{{ \Illuminate\Support\Str::limit($produto->descricao_curta, 70) }}</p>
        <div class="card-foot">
            <span class="price">{{ number_format($produto->preco, 2, ',', '.') }} €</span>
            @auth
                @if (auth()->user()->isAdmin())
                    <span class="small muted">Gestão</span>
                @else
                    <form method="POST" action="{{ route('carrinho.adicionar', $produto) }}" class="inline-form">
                        @csrf
                        <button class="btn btn-sm" type="submit" @disabled($produto->stock < 1)>Comprar</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-sm">Comprar</a>
            @endauth
        </div>
    </div>
</article>
