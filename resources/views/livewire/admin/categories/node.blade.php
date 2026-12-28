<li wire:key="category-{{ $node->id }}">
    <div class="tree__row">
        <div class="tree__name">
            <span class="tree__icon"><x-icon :name="$node->iconName()" :size="16" /></span>
            <span>{{ $node->displayName() }}</span>
            @unless ($node->is_active)
                <x-badge status="suspended" :label="__('ui.admin.hidden')" />
            @endunless
            <span class="tree__slug">{{ $node->slug }}</span>
        </div>
        <div class="cluster" style="gap: var(--space-1);">
            <button type="button" class="btn btn--sm" wire:click="edit({{ $node->id }})">{{ __('ui.admin.edit') }}</button>
            <button type="button" class="btn btn--sm" wire:click="toggleActive({{ $node->id }})">
                {{ $node->is_active ? __('ui.admin.hide') : __('ui.admin.show') }}
            </button>
            <button type="button" class="btn btn--sm btn--danger" wire:click="delete({{ $node->id }})"
                    wire:confirm="{{ __('ui.admin.delete_confirm', ['name' => $node->displayName()]) }}">{{ __('ui.admin.delete') }}</button>
        </div>
    </div>

    @if ($node->children->isNotEmpty())
        <ul>
            @foreach ($node->children as $child)
                @include('livewire.admin.categories.node', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
