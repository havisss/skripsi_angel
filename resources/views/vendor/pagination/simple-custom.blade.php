@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="pagination-nav">
        <div class="pagination-mobile" style="display: flex;">
            @if ($paginator->onFirstPage())
                <span class="pagination-item pagination-item--mobile pagination-item--disabled">
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="pagination-item pagination-item--mobile">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="pagination-item pagination-item--mobile">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <span class="pagination-item pagination-item--mobile pagination-item--disabled">
                    {!! __('pagination.next') !!}
                </span>
            @endif
        </div>
    </nav>
@endif
