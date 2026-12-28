<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

/**
 * A buyer's request for quotation on one listing.
 */
class Rfq extends Model
{
    public const OPEN = 'open';

    public const QUOTED = 'quoted';

    public const ACCEPTED = 'accepted';

    public const CANCELLED = 'cancelled';

    protected $fillable = [
        'reference', 'product_id', 'buyer_id', 'supplier_id', 'quantity', 'unit',
        'destination_country_id', 'message', 'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $rfq) {
            $rfq->reference ??= 'RFQ-'.strtoupper(Str::random(6));
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function destinationCountry(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'destination_country_id');
    }

    public function quote(): HasOne
    {
        return $this->hasOne(Quote::class);
    }

    public function scopeForBuyer(Builder $query, ?User $user): Builder
    {
        return $query->where('buyer_id', $user?->id ?? 0);
    }

    public function scopeForSupplier(Builder $query, ?Supplier $supplier): Builder
    {
        return $query->where('supplier_id', $supplier?->id ?? 0);
    }

    public function isOpen(): bool
    {
        return in_array($this->status, [self::OPEN, self::QUOTED], true);
    }

    public function statusLabel(): string
    {
        return __('ui.quote.status_'.$this->status);
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            self::QUOTED => 'info',
            self::ACCEPTED => 'approved',
            self::CANCELLED => 'cancelled',
            default => 'pending',
        };
    }

    public function quantityLabel(): string
    {
        return number_format($this->quantity).' '.$this->unit;
    }
}
