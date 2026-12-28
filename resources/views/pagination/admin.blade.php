@if ($paginator->hasPages())
    <nav class="pagination" role="navigation">
        <div class="cluster" style="gap: var(--space-1);">
            @if ($paginator->onFirstPage())
                <span class="btn btn--sm btn--ghost" aria-disabled="true">{{ __('ui.pagination.prev') }}</span>
            @else
                <button type="button" class="btn btn--sm btn--ghost" wire:click="previousPage" wire:loading.attr="disabled">{{ __('ui.pagination.prev') }}</button>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="muted text-xs">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="btn btn--sm btn--primary" aria-current="page">{{ $page }}</span>
                        @else
                            <button type="button" class="btn btn--sm btn--ghost" wire:click="gotoPage({{ $page }})">{{ $page }}</button>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <button type="button" class="btn btn--sm btn--ghost" wire:click="nextPage" wire:loading.attr="disabled">{{ __('ui.pagination.next') }}</button>
            @else
                <span class="btn btn--sm btn--ghost" aria-disabled="true">{{ __('ui.pagination.next') }}</span>
            @endif
        </div>
        <span class="muted text-xs">{{ __('ui.pagination.showing', ['from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total()]) }}</span>
    </nav>
@endif
