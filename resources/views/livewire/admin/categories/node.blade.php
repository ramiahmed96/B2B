<li wire:key="category-{{ $node->id }}">
    <div class="tree__row">
        <div class="tree__name">
            <span class="tree__icon" aria-hidden="true">{{ strtoupper(substr($node->name, 0, 1)) }}</span>
            <span>{{ $node->name }}</span>
            @unless ($node->is_active)
                <x-badge status="suspended" label="Hidden" />
            @endunless
            <span class="muted text-sm">{{ $node->slug }}</span>
        </div>
        <div class="cluster">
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
