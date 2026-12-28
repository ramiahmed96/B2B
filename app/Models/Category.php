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

    /**
     * Authored icon name for this trade line (see resources/views/components/icon.blade.php).
     */
    public function iconName(): string
    {
        return match (true) {
            str_contains($this->slug, 'produce') => 'leaf',
            str_contains($this->slug, 'food') => 'jar',
            str_contains($this->slug, 'textile'), str_contains($this->slug, 'garment') => 'spool',
            str_contains($this->slug, 'building') => 'bricks',
            str_contains($this->slug, 'chemical') => 'flask',
            str_contains($this->slug, 'handicraft') => 'vase',
            str_contains($this->slug, 'machinery') => 'gear',
            str_contains($this->slug, 'packaging') => 'box',
            str_contains($this->slug, 'leather'), str_contains($this->slug, 'footwear') => 'shoe',
            str_contains($this->slug, 'cosmetic') => 'bottle',
            default => 'layers',
        };
    }

    /**
     * Locale-aware display name: Arabic when present and the locale is ar.
     */
    public function displayName(): string
    {
        return app()->getLocale() === 'ar' && filled($this->name_ar) ? $this->name_ar : $this->name;
    }

    public function displayDescription(): ?string
    {
        return app()->getLocale() === 'ar' && filled($this->description_ar) ? $this->description_ar : $this->description;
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
