<li wire:key="category-{{ $node->id }}">
    <div class="tree__row">
        <div class="tree__name">
            <span class="tree__icon"><x-icon :name="$node->iconName()" :size="16" /></span>
            <span>{{ $node->name }}</span>
            @unless ($node->is_active)
                <x-badge status="suspended" label="Hidden" />
            @endunless
            <span class="tree__slug">{{ $node->slug }}</span>
        </div>
        <div class="cluster" style="gap: var(--space-1);">
            <button type="button" class="btn btn--sm" wire:click="edit({{ $node->id }})">Edit</button>
            <button type="button" class="btn btn--sm" wire:click="toggleActive({{ $node->id }})">
                {{ $node->is_active ? 'Hide' : 'Show' }}
            </button>
            <button type="button" class="btn btn--sm btn--danger" wire:click="delete({{ $node->id }})"
                    wire:confirm="Delete {{ $node->name }}?">Delete</button>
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
