<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Platform fee and tax defaults. Egypt's standard VAT is the starting tax
 * rate; an admin changes both on the Fees & tax screen, no deploy needed.
 */
class CommercialSettingSeeder extends Seeder
{
    public function run(): void
    {
        if (Setting::query()->where('key', 'platform_fee_percent')->exists()) {
            return;
        }

        Setting::put('platform_fee_percent', 2.5, 'commercial');
        Setting::put('tax_percent', 14, 'commercial');
    }
}
