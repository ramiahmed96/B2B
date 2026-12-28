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

        if (! $admin->hasRole('super-admin')) {
            $admin->assignRole('super-admin');
        }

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

        if (! $demo->hasRole('buyer')) {
            $demo->assignRole('buyer');
        }
    }
}
