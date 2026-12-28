<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['Nile Delta Farms', 'EG', 'Tanta', true, 22, 'Cooperative of 40 farms in the Delta growing citrus, grapes and strawberries for export.'],
            ['Alexandria Cotton Mills', 'EG', 'Alexandria', true, 34, 'Spinning and weaving long-staple Giza cotton for garment makers.'],
            ['Suez Packaging Industries', 'EG', 'Suez', true, 15, 'Corrugated cartons, flexible films and labels for export packing lines.'],
            ['Sinai Stone Works', 'EG', 'Shak El Thoban', true, 19, 'Marble, granite and travertine blocks and slabs.'],
            ['Cairo Chemical Solutions', 'EG', '6th of October City', true, 12, 'Industrial salts, fertilisers and polymer additives.'],
            ['El Mina Handicrafts', 'EG', 'Cairo', false, 8, 'Handmade rugs, glassware and copper work in small export runs.'],
            ['Delta Food Processing', 'EG', 'Damanhour', true, 26, 'Olive oil, pickles and tahini for private label programmes.'],
            ['Giza Leather Group', 'EG', 'Cairo', false, 11, 'Finished leather, shoe uppers and bags.'],
            ['Anatolia Textiles', 'TR', 'Denizli', true, 28, 'Towels, bedding and home textiles woven in Denizli.'],
            ['Gulf Machinery Trading', 'AE', 'Dubai', true, 16, 'Food processing and packaging machinery, plus spare parts.'],
            ['Ningbo Trade Partners', 'CN', 'Ningbo', false, 9, 'Machinery parts, hardware and tooling for the Middle East.'],
            ['Barcelona Cosmetic Lab', 'ES', 'Barcelona', true, 14, 'Contract manufacturing for skincare and hair care lines.'],
        ];

        foreach ($suppliers as [$name, $code, $city, $verified, $years, $description]) {
            Supplier::updateOrCreate(
                ['slug' => str()->slug($name)],
                [
                    'name' => $name,
                    'country_id' => Country::query()->where('code', $code)->value('id'),
                    'city' => $city,
                    'is_verified' => $verified,
                    'years_trading' => $years,
                    'description' => $description,
                ],
            );
        }
    }
}
