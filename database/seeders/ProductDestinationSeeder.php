<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Product;
use App\Models\ProductDestination;
use Illuminate\Database\Seeder;

class ProductDestinationSeeder extends Seeder
{
    /**
     * Realistic shipping coverage: a third of the catalogue ships anywhere,
     * everything else lists a handful of named markets. Lead times build on the
     * product's own lead time so a buyer sees a believable spread.
     */
    public function run(): void
    {
        $markets = Country::query()
            ->whereIn('code', ['SA', 'AE', 'DE', 'IT', 'TR', 'GB', 'FR', 'US', 'KE', 'NG'])
            ->get()
            ->keyBy('code');

        $products = Product::query()->orderBy('id')->get();

        foreach ($products as $index => $product) {
            $base = (int) ($product->lead_time_days ?: 14);

            if ($index % 3 === 0) {
                // Ships anywhere: one worldwide row is enough, no country list needed.
                ProductDestination::updateOrCreate(
                    ['product_id' => $product->id, 'country_id' => null],
                    ['lead_time_days' => $base + 3],
                );

                continue;
            }

            $picks = array_slice(['SA', 'AE', 'DE', 'IT', 'TR', 'GB', 'FR', 'US', 'KE', 'NG'], $index % 5, 4);

            foreach ($picks as $offset => $code) {
                $country = $markets->get($code);

                if ($country === null) {
                    continue;
                }

                ProductDestination::updateOrCreate(
                    ['product_id' => $product->id, 'country_id' => $country->id],
                    ['lead_time_days' => $base + 2 + ($offset * 4)],
                );
            }
        }
    }
}
