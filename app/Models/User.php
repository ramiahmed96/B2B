<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'country_id', 'supplier_id', 'phone', 'locale', 'is_active', 'account_type',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * True when this account answers requests for the given supplier.
     */
    public function sellsFor(?Supplier $supplier): bool
    {
        return $supplier !== null && $this->supplier_id === $supplier->id;
    }

    /**
     * Capabilities are additive: one account can buy and sell at the same time.
     */
    public function canBuy(): bool
    {
        return $this->hasAnyRole(['buyer', 'admin', 'super-admin']);
    }

    public function canSell(): bool
    {
        return $this->hasAnyRole(['vendor', 'admin', 'super-admin']);
    }

    public function capabilityLabel(): string
    {
        return match (true) {
            $this->canBuy() && $this->canSell() => 'both',
            $this->canSell() => 'sell',
            default => 'buy',
        };
    }

    public function isAdmin(): bool
    {
        return $this->hasAnyRole(['super-admin', 'admin']);
    }

    public function isStaff(): bool
    {
        return $this->hasAnyRole(['super-admin', 'admin', 'moderator']);
    }
}
