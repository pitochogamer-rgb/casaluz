@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Paginação">
        @if ($paginator->onFirstPage())
            <span class="disabled">‹ Anterior</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Anterior</a>
        @endif

        @php
            $inicio = max(1, $paginator->currentPage() - 2);
            $fim = min($paginator->lastPage(), $paginator->currentPage() + 2);
        @endphp

        @if ($inicio > 1)
            <a href="{{ $paginator->url(1) }}">1</a>
            @if ($inicio > 2)
                <span class="disabled">…</span>
            @endif
        @endif

        @for ($pagina = $inicio; $pagina <= $fim; $pagina++)
            @if ($pagina == $paginator->currentPage())
                <span class="active">{{ $pagina }}</span>
            @else
                <a href="{{ $paginator->url($pagina) }}">{{ $pagina }}</a>
            @endif
        @endfor

        @if ($fim < $paginator->lastPage())
            @if ($fim < $paginator->lastPage() - 1)
                <span class="disabled">…</span>
            @endif
            <a href="{{ $paginator->url($paginator->lastPage()) }}">{{ $paginator->lastPage() }}</a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Seguinte ›</a>
        @else
            <span class="disabled">Seguinte ›</span>
        @endif
    </nav>
@endif
