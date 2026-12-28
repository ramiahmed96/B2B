<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Local bootstrap account. Change the password before any real deployment.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => env('B2B_SEED_ADMIN_EMAIL', 'admin@b2b.test')],
            [
                'name' => env('B2B_SEED_ADMIN_NAME', 'Marketplace Admin'),
                'password' => env('B2B_SEED_ADMIN_PASSWORD', 'password'),
                'country_id' => Country::query()->where('code', config('b2b.default_country'))->value('id'),
                'locale' => 'en',
                'email_verified_at' => now(),
            ],
        );

        // The admin also trades, so the seed shows one login holding buy and sell.
        $admin->syncRoles(['super-admin', 'vendor', 'buyer']);
        $admin->forceFill(['account_type' => 'both'])->save();

        $demo = User::firstOrCreate(
            ['email' => 'buyer@b2b.test'],
            [
                'name' => 'Nour Hassan',
                'password' => env('B2B_SEED_ADMIN_PASSWORD', 'password'),
                'country_id' => Country::query()->where('code', 'EG')->value('id'),
                'phone' => '+20 100 555 0142',
                'locale' => 'en',
                'email_verified_at' => now(),
            ],
        );

        $demo->syncRoles(['buyer']);
        $demo->forceFill(['account_type' => 'buy'])->save();

        $trader = User::firstOrCreate(
            ['email' => 'trader@b2b.test'],
            [
                'name' => 'Hana Selim',
                'password' => env('B2B_SEED_ADMIN_PASSWORD', 'password'),
                'country_id' => Country::query()->where('code', 'EG')->value('id'),
                'phone' => '+20 100 555 0199',
                'locale' => 'en',
                'email_verified_at' => now(),
            ],
        );

        $trader->syncRoles(['buyer', 'vendor']);
        // Hana trades as Alexandria Cotton Mills, so the requests that arrive for
        // that supplier's listings land in her selling inbox.
        $trader->forceFill([
            'account_type' => 'both',
            'supplier_id' => \App\Models\Supplier::query()->where('slug', 'alexandria-cotton-mills')->value('id'),
        ])->save();
    }
}
