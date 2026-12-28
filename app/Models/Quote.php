<?php

namespace App\Models;

use App\Support\Pricing;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * The supplier's price and lead time for one RFQ. The totals run through the
 * same Pricing support the rest of the site uses, so the fee and tax on a quote
 * match the fee and tax shown on the listing.
 */
class Quote extends Model
{
    public const SENT = 'sent';

    public const ACCEPTED = 'accepted';

    public const WITHDRAWN = 'withdrawn';

    protected $fillable = [
        'rfq_id', 'supplier_id', 'quantity', 'unit_price', 'lead_time_days',
        'valid_until', 'message', 'status', 'accepted_at',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'valid_until' => 'date',
            'accepted_at' => 'datetime',
        ];
    }

    public function rfq(): BelongsTo
    {
        return $this->belongsTo(Rfq::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    /**
     * @return array{quantity: int, unit: float, subtotal: float, fee: float, tax: float, total: float}
     */
    public function totals(): array
    {
        return Pricing::orderTotals((float) $this->unit_price, (int) $this->quantity);
    }

    public function isExpired(): bool
    {
        return $this->valid_until !== null && $this->valid_until->isPast();
    }

    public function statusLabel(): string
    {
        return __('ui.quote.status_'.$this->status);
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            self::ACCEPTED => 'approved',
            self::WITHDRAWN => 'cancelled',
            default => 'info',
        };
    }
}
