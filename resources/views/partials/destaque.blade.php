@if (! empty($destaqueAleatorio))
    <section class="destaque" aria-label="Produto em destaque">
        <a href="{{ route('produtos.show', $destaqueAleatorio) }}">
            <img src="{{ $destaqueAleatorio->imagem }}" alt="{{ $destaqueAleatorio->nome }}">
        </a>
        <div>
            <span class="kicker">✨ Destaque do momento</span>
            <h3>{{ $destaqueAleatorio->nome }}</h3>
            <p>{{ $destaqueAleatorio->descricao_curta }} · {{ $destaqueAleatorio->categoria->nome ?? 'CasaLuz' }}</p>
            <div style="display:flex;gap:.7rem;align-items:center;flex-wrap:wrap">
                <span class="price">{{ number_format($destaqueAleatorio->preco, 2, ',', '.') }} €</span>
                <a href="{{ route('produtos.show', $destaqueAleatorio) }}" class="btn btn-sm">Ver produto</a>
                <a href="{{ route('produtos.index', ['categoria' => $destaqueAleatorio->categoria->slug ?? null]) }}" class="btn btn-outline btn-sm">
                    Mais em {{ $destaqueAleatorio->categoria->nome ?? 'loja' }}
                </a>
            </div>
        </div>
    </section>
@endif
