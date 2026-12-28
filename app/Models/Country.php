<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'native_name', 'dial_code', 'currency_code', 'flag_emoji',
        'is_default', 'is_active', 'allows_registration', 'allows_buying', 'allows_selling', 'position',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'allows_registration' => 'boolean',
            'allows_buying' => 'boolean',
            'allows_selling' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_default')->orderBy('name');
    }

    public static function default(): ?self
    {
        return static::query()->where('is_default', true)->first()
            ?? static::query()->where('code', config('b2b.default_country'))->first()
            ?? static::query()->active()->ordered()->first();
    }

    public function label(): string
    {
        if (app()->getLocale() === 'ar') {
            return filled($this->name_ar) ? $this->name_ar : $this->name;
        }

        return $this->name;
    }
}
