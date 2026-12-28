<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            CountrySeeder::class,
            CurrencySeeder::class,
            CommercialSettingSeeder::class,
            CategorySeeder::class,
            SupplierSeeder::class,
            AdminUserSeeder::class,
            ProductSeeder::class,
            ProductDestinationSeeder::class,
            ArabicContentSeeder::class,
        ]);

        // Demo traffic for the analytics screen. Skipped in tests so suites stay fast.
        if (! app()->environment('testing')) {
            $this->call(DemoTrafficSeeder::class);
        }
    }
}
