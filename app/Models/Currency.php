<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $fillable = ['code', 'name', 'name_ar', 'symbol', 'rate', 'is_enabled', 'position'];

    protected function casts(): array
    {
        return [
            'rate' => 'decimal:6',
            'is_enabled' => 'boolean',
        ];
    }

    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where('is_enabled', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('code');
    }

    public static function base(): string
    {
        return (string) config('b2b.currency.base', 'USD');
    }

    public static function selected(): ?self
    {
        $code = session('currency_code');

        if (filled($code)) {
            $currency = static::query()->where('code', strtoupper((string) $code))->where('is_enabled', true)->first();

            if ($currency !== null) {
                return $currency;
            }
        }

        return static::query()->where('code', static::base())->first()
            ?? static::query()->enabled()->ordered()->first();
    }

    public function label(): string
    {
        return app()->getLocale() === 'ar' && filled($this->name_ar) ? $this->name_ar : $this->name;
    }
}
