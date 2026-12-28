<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'name_ar', 'slug', 'category_id', 'supplier_id', 'description', 'description_ar',
        'price_min', 'price_max', 'currency', 'moq', 'unit', 'status', 'is_featured',
        'image_path', 'lead_time_days',
    ];

    protected function casts(): array
    {
        return [
            'price_min' => 'decimal:2',
            'price_max' => 'decimal:2',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function destinations(): HasMany
    {
        return $this->hasMany(ProductDestination::class)->orderBy('country_id');
    }

    /** True when at least one destination row covers every country. */
    public function shipsAnywhere(): bool
    {
        return $this->destinations->contains(fn (ProductDestination $destination) => $destination->isAnywhere());
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Listings a buyer in the given country can actually receive: a destination
     * row for that country, or one worldwide row. This is what the country
     * control in the tab bar filters on.
     */
    public function scopeShipsTo(Builder $query, ?string $countryCode): Builder
    {
        if (blank($countryCode)) {
            return $query;
        }

        return $query->whereHas('destinations', function (Builder $destination) use ($countryCode) {
            $destination->whereNull('country_id')
                ->orWhereHas('country', fn (Builder $country) => $country->where('code', strtoupper($countryCode)));
        });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function displayName(): string
    {
        return app()->getLocale() === 'ar' && filled($this->name_ar) ? $this->name_ar : $this->name;
    }

    public function displayDescription(): ?string
    {
        return app()->getLocale() === 'ar' && filled($this->description_ar) ? $this->description_ar : $this->description;
    }

    public function priceLabel(): string
    {
        $min = \App\Support\Money::format((float) $this->price_min);

        if ($this->price_max === null) {
            return $min.' / '.$this->unit;
        }

        return $min.' – '.\App\Support\Money::format((float) $this->price_max).' / '.$this->unit;
    }

    /**
     * Photograph when one is licensed for this trade line, authored SVG tile otherwise.
     */
    public function imageUrl(): string
    {
        if ($this->hasPhoto()) {
            return asset('media/products/'.$this->image_path);
        }

        return route('product.image', ['product' => $this, 'v' => 2]);
    }

    public function hasPhoto(): bool
    {
        return $this->image_path !== null && \Illuminate\Support\Facades\Storage::disk('product_photos')->exists($this->image_path);
    }

    public function leadTimeLabel(): ?string
    {
        return $this->lead_time_days === null
            ? null
            : __('ui.card.lead_value', ['days' => $this->lead_time_days]);
    }

    public function moqLabel(): string
    {
        return __('ui.card.moq_value', ['qty' => number_format($this->moq), 'unit' => $this->unit]);
    }
}
