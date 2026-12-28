@if ($paginator->hasPages())
    <nav aria-label="{{ __('ui.pagination.next') }}">
        <ul class="pagination">
            <li class="{{ $paginator->onFirstPage() ? 'is-disabled' : '' }}">
                @if ($paginator->onFirstPage())
                    <span>&larr; {{ __('ui.pagination.prev') }}</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev">&larr; {{ __('ui.pagination.prev') }}</a>
                @endif
            </li>
            <li class="is-current"><span><bdi dir="ltr">{{ __('ui.pagination.page_of', ['page' => $paginator->currentPage(), 'last' => $paginator->lastPage()]) }}</bdi></span></li>
            <li class="{{ $paginator->hasMorePages() ? '' : 'is-disabled' }}">
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('ui.pagination.next') }} &rarr;</a>
                @else
                    <span>{{ __('ui.pagination.next') }} &rarr;</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
