<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'category_id', 'supplier_id', 'description',
        'price_min', 'price_max', 'currency', 'moq', 'unit', 'status', 'is_featured',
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

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function priceLabel(): string
    {
        $symbol = match ($this->currency) {
            'EGP' => 'EGP ',
            'EUR' => '€',
            default => 'US$ ',
        };

        $min = rtrim(rtrim(number_format((float) $this->price_min, 2, '.', ','), '0'), '.');

        if ($this->price_max === null) {
            return $symbol.$min.' / '.$this->unit;
        }

        $max = rtrim(rtrim(number_format((float) $this->price_max, 2, '.', ','), '0'), '.');

        return $symbol.$min.' – '.$max.' / '.$this->unit;
    }

    public function moqLabel(): string
    {
        return 'MOQ '.number_format($this->moq).' '.$this->unit;
    }
}
