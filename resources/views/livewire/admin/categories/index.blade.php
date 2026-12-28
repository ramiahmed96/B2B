<div class="stack">
    @error('delete') <div class="flash flash--error">{{ $message }}</div> @enderror

    <div class="page-head">
        <div>
            <h2>Categories</h2>
            <p>Two levels is the sweet spot for sourcing: a trade line, then the products buyers actually search for.</p>
        </div>
        <button type="button" class="btn btn--primary btn--sm" wire:click="create">
            <x-icon name="layers" :size="15" /> New category
        </button>
    </div>

    @if ($showForm)
        <form class="card card--elevated" wire:submit="save">
            <div class="card__header">
                <h2>{{ $editingId ? 'Edit category' : 'New category' }}</h2>
                <button type="button" class="btn btn--ghost btn--sm" wire:click="$set('showForm', false)">Close</button>
            </div>
            <div class="card__body">
                <div class="grid grid--2">
                    <label class="field">
                        <span class="label">Name</span>
                        <input class="input" type="text" wire:model="name" placeholder="Fresh produce">
                        @error('name') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field">
                        <span class="label">Parent</span>
                        <select class="select" wire:model="parent_id">
                            <option value="">Top level</option>
                            @foreach ($parents as $parent)
                                @continue($editingId === $parent->id)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
                        @error('parent_id') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field">
                        <span class="label">Icon code <span class="muted">(optional label)</span></span>
                        <input class="input" type="text" wire:model="icon" placeholder="leaf" maxlength="64">
                    </label>
                    <label class="field">
                        <span class="label">Position</span>
                        <input class="input" type="number" wire:model="position" min="0" max="999">
                    </label>
                    <label class="field" style="grid-column: 1 / -1;">
                        <span class="label">Description</span>
                        <textarea class="textarea" wire:model="description" placeholder="What buyers expect to find here."></textarea>
                    </label>
                </div>
                <label class="checkbox">
                    <input type="checkbox" wire:model="is_active">
                    <span>Visible in the marketplace</span>
                </label>
            </div>
            <div class="card__footer cluster">
                <button type="submit" class="btn btn--primary">Save category</button>
                <button type="button" class="btn btn--ghost" wire:click="$set('showForm', false)">Cancel</button>
            </div>
        </form>
    @endif

    <div class="card">
        <div class="card__body">
            <ul class="tree">
                @forelse ($tree as $node)
                    @include('livewire.admin.categories.node', ['node' => $node])
                @empty
                    <li>
                        <div class="empty">
                            <span class="empty__icon"><x-icon name="layers" :size="20" /></span>
                            <strong>No categories yet</strong>
                            <p>Create the first trade line and it shows up on the marketplace home page immediately.</p>
                        </div>
                    </li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
