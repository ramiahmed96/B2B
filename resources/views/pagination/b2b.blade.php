@if ($paginator->hasPages())
    <nav aria-label="Pagination">
        <ul class="pagination">
            <li class="{{ $paginator->onFirstPage() ? 'is-disabled' : '' }}">
                @if ($paginator->onFirstPage())
                    <span>&larr; Prev</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev">&larr; Prev</a>
                @endif
            </li>
            <li class="is-current"><span>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span></li>
            <li class="{{ $paginator->hasMorePages() ? '' : 'is-disabled' }}">
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next">Next &rarr;</a>
                @else
                    <span>Next &rarr;</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
