<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id', 'name', 'slug', 'icon', 'description', 'position', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('position');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeRoots(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('name');
    }

    /**
     * Active categories as a nested tree, one query deep.
     *
     * @return Collection<int, self>
     */
    public static function tree(): Collection
    {
        $all = static::query()->active()->ordered()->get();

        $byParent = $all->groupBy('parent_id');

        $attach = function (self $category) use (&$attach, $byParent): self {
            $children = $byParent->get($category->id, collect())
                ->map(fn (self $child) => $attach($child));
            $category->setRelation('children', $children);

            return $category;
        };

        return $byParent->get('', collect())->map(fn (self $root) => $attach($root))->values();
    }

    public function depth(): int
    {
        $depth = 0;
        $node = $this;
        while ($node->parent_id !== null && $depth < 10) {
            $node = $node->parent()->first();
            if ($node === null) {
                break;
            }
            $depth++;
        }

        return $depth;
    }

    public function breadcrumb(): array
    {
        $trail = [];
        $node = $this;
        while ($node !== null) {
            array_unshift($trail, $node->name);
            $node = $node->parent_id ? $node->parent()->first() : null;
        }

        return $trail;
    }
}
