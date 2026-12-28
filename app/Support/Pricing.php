<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Platform fee and tax, kept in settings so an admin can change them without a
 * deploy. Both are percentages applied to the USD base price; the totals are
 * handed to Money so the visitor sees them in the currency they picked.
 */
class Pricing
{
    public const FEE_KEY = 'platform_fee_percent';

    public const TAX_KEY = 'tax_percent';

    public static function feePercent(): float
    {
        return max(0.0, min(100.0, (float) Setting::get(self::FEE_KEY, 0)));
    }

    public static function taxPercent(): float
    {
        return max(0.0, min(100.0, (float) Setting::get(self::TAX_KEY, 0)));
    }

    /**
     * @return array{base: float, fee: float, tax: float, total: float}
     */
    public static function breakdown(float $base): array
    {
        $fee = round($base * self::feePercent() / 100, 2);
        $tax = round($base * self::taxPercent() / 100, 2);

        return [
            'base' => $base,
            'fee' => $fee,
            'tax' => $tax,
            'total' => $base + $fee + $tax,
        ];
    }

    /**
     * The whole order at the listing's minimum order quantity: what the buyer
     * pays the supplier, the platform fee and the tax, and the total.
     *
     * @return array{quantity: int, unit: float, base: float, fee: float, tax: float, total: float}
     */
    public static function quote(\App\Models\Product $product, ?int $quantity = null): array
    {
        $quantity = max(1, $quantity ?? (int) $product->moq);
        $unit = self::breakdown((float) $product->price_min);

        return [
            'quantity' => $quantity,
            'unit' => $unit['total'],
            'base' => round($unit['base'] * $quantity, 2),
            'fee' => round($unit['fee'] * $quantity, 2),
            'tax' => round($unit['tax'] * $quantity, 2),
            'total' => round($unit['total'] * $quantity, 2),
        ];
    }

    /**
     * A supplier quote turned into the money a buyer would pay: the supplier
     * subtotal first, then the platform fee and the tax on top of it.
     *
     * @return array{quantity: int, unit: float, subtotal: float, fee: float, tax: float, total: float}
     */
    public static function orderTotals(float $unitPrice, int $quantity): array
    {
        $quantity = max(1, $quantity);
        $subtotal = round($unitPrice * $quantity, 2);
        $split = self::breakdown($subtotal);

        return [
            'quantity' => $quantity,
            'unit' => round($unitPrice, 2),
            'subtotal' => $subtotal,
            'fee' => $split['fee'],
            'tax' => $split['tax'],
            'total' => $split['total'],
        ];
    }

    public static function percentLabel(float $percent): string
    {
        $label = rtrim(rtrim(number_format($percent, 2, '.', ','), '0'), '.');

        return ($label === '' ? '0' : $label).'%';
    }

    public static function enabled(): bool
    {
        return self::feePercent() > 0 || self::taxPercent() > 0;
    }
}
