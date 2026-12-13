@if ($paginator->hasPages())
    <nav class="support-pagination" role="navigation" aria-label="Navegación de páginas">
        <p class="support-pagination-summary">
            Mostrando
            <strong>{{ $paginator->firstItem() ?? 0 }}</strong>
            a
            <strong>{{ $paginator->lastItem() ?? 0 }}</strong>
            de
            <strong>{{ $paginator->total() }}</strong>
            resultados
        </p>

        <div class="support-pagination-links">
            @if ($paginator->onFirstPage())
                <span class="support-pagination-link disabled" aria-disabled="true">
                    <span class="support-pagination-chevron" aria-hidden="true">‹</span>
                    <span class="support-pagination-label">Anterior</span>
                </span>
            @else
                <a class="support-pagination-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Ir a la página anterior">
                    <span class="support-pagination-chevron" aria-hidden="true">‹</span>
                    <span class="support-pagination-label">Anterior</span>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="support-pagination-dots" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="support-pagination-page active" aria-current="page" aria-label="Página {{ $page }}">
                                {{ $page }}
                            </span>
                        @else
                            <a class="support-pagination-page" href="{{ $url }}" aria-label="Ir a la página {{ $page }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="support-pagination-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Ir a la página siguiente">
                    <span class="support-pagination-label">Siguiente</span>
                    <span class="support-pagination-chevron" aria-hidden="true">›</span>
                </a>
            @else
                <span class="support-pagination-link disabled" aria-disabled="true">
                    <span class="support-pagination-label">Siguiente</span>
                    <span class="support-pagination-chevron" aria-hidden="true">›</span>
                </span>
            @endif
        </div>
    </nav>
@endif
