<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * A confirmed deal. The amounts and the fee and tax rates are stored on the row
 * at the moment of acceptance, so the paperwork never shifts afterwards.
 */
class Order extends Model
{
    public const CONFIRMED = 'confirmed';

    public const PROCESSING = 'processing';

    public const SHIPPED = 'shipped';

    public const CANCELLED = 'cancelled';

    protected $fillable = [
        'reference', 'rfq_id', 'quote_id', 'buyer_id', 'supplier_id', 'product_id',
        'product_name', 'quantity', 'unit', 'unit_price', 'subtotal', 'fee_percent',
        'fee', 'tax_percent', 'tax', 'total', 'currency', 'status', 'placed_at',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'fee_percent' => 'decimal:2',
            'fee' => 'decimal:2',
            'tax_percent' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'placed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $order) {
            $order->reference ??= 'ORD-'.strtoupper(Str::random(6));
            $order->placed_at ??= now();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    public function rfq(): BelongsTo
    {
        return $this->belongsTo(Rfq::class);
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if ($user === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function (Builder $inner) use ($user) {
            $inner->where('buyer_id', $user->id);

            if ($user->supplier_id !== null) {
                $inner->orWhere('supplier_id', $user->supplier_id);
            }
        });
    }

    public function isBuyer(?User $user): bool
    {
        return $user !== null && $this->buyer_id === $user->id;
    }

    public function isSupplier(?User $user): bool
    {
        return $user !== null && $user->supplier_id !== null && $this->supplier_id === $user->supplier_id;
    }

    public function statusLabel(): string
    {
        return __('ui.order.status_'.$this->status);
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            self::SHIPPED => 'delivered',
            self::CANCELLED => 'cancelled',
            self::PROCESSING => 'pending',
            default => 'approved',
        };
    }
}
