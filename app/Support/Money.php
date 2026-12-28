<?php

namespace App\Support;

use App\Models\Currency;

/**
 * One formatter for every price on the site.
 *
 * Prices are stored in the base currency (USD). Everything a visitor sees is
 * converted from that base into the currency chosen in the tab bar, so changing
 * the control re-prices cards, product pages and the RFQ page together.
 */
class Money
{
    public static function convert(float $amountInBase): float
    {
        $currency = Currency::selected();

        if ($currency === null || $currency->code === Currency::base()) {
            return $amountInBase;
        }

        return $amountInBase * (float) $currency->rate;
    }

    public static function format(float $amountInBase, int $decimals = 2): string
    {
        $currency = Currency::selected();
        $value = self::convert($amountInBase);

        $formatted = rtrim(rtrim(number_format($value, $decimals, '.', ','), '0'), '.');
        $formatted = $formatted === '' ? '0' : $formatted;

        return ($currency?->symbol ?? 'US$').' '.$formatted;
    }

    public static function symbol(): string
    {
        return Currency::selected()?->symbol ?? 'US$';
    }

    public static function code(): string
    {
        return Currency::selected()?->code ?? Currency::base();
    }
}
