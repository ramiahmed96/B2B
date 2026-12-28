<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * The starting set. Adding or removing a currency is an admin action, not a
     * code change; these rows just give the marketplace something to open with.
     * Rates are against USD, the base prices are stored in.
     */
    public function run(): void
    {
        $currencies = [
            ['USD', 'US dollar', 'دولار أمريكي', 'US$', 1.000000, 0],
            ['EGP', 'Egyptian pound', 'جنيه مصري', 'EGP', 48.500000, 1],
            ['EUR', 'Euro', 'يورو', '€', 0.920000, 2],
            ['SAR', 'Saudi riyal', 'ريال سعودي', 'SAR', 3.750000, 3],
            ['AED', 'UAE dirham', 'درهم إماراتي', 'AED', 3.672500, 4],
            ['RUB', 'Russian rouble', 'روبل روسي', 'RUB', 92.000000, 5],
        ];

        foreach ($currencies as [$code, $name, $nameAr, $symbol, $rate, $position]) {
            Currency::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'name_ar' => $nameAr,
                    'symbol' => $symbol,
                    'rate' => $rate,
                    'is_enabled' => true,
                    'position' => $position,
                ],
            );
        }
    }
}
