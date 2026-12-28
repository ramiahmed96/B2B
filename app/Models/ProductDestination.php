<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductDestination extends Model
{
    protected $fillable = ['product_id', 'country_id', 'lead_time_days', 'note'];

    protected function casts(): array
    {
        return [
            'lead_time_days' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /** A destination with no country means the supplier ships worldwide. */
    public function scopeAnywhere(Builder $query): Builder
    {
        return $query->whereNull('country_id');
    }

    public function isAnywhere(): bool
    {
        return $this->country_id === null;
    }

    public function label(): string
    {
        return $this->isAnywhere()
            ? __('ui.card.anywhere')
            : ($this->country?->label() ?? __('ui.card.anywhere'));
    }

    public function leadLabel(): string
    {
        return __('ui.card.days', ['days' => $this->lead_time_days]);
    }
}
