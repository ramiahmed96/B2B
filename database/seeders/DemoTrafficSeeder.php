<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Country;
use App\Models\Currency;
use App\Models\PageView;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Demo traffic and demo control-room activity, so the analytics screen has
 * something honest to show on a fresh install. Nothing here is real visitor
 * data; it is generated once, and skipped when the rows already exist.
 */
class DemoTrafficSeeder extends Seeder
{
    public function run(): void
    {
        if (PageView::query()->exists()) {
            return;
        }

        mt_srand(20261228);

        $countries = Country::query()->pluck('code')->all() ?: ['EG'];
        $products = Product::query()->orderBy('id')->limit(16)->get(['id', 'slug']);
        $categories = Category::query()->whereNotNull('parent_id')->orderBy('id')->limit(10)->pluck('slug')->all();

        if ($products->isEmpty()) {
            return;
        }

        $paths = [['/', 34], ['/products', 26], ['/register', 4], ['/login', 3]];

        foreach ($products as $product) {
            $paths[] = ['/products/'.$product->slug, 2];
        }

        foreach (collect($categories)->take(6) as $slug) {
            $paths[] = ['/products?category='.$slug, 1];
        }

        $visitors = [];
        for ($i = 1; $i <= 260; $i++) {
            $visitors[] = sprintf('demo-visitor-%04d-%04d', $i, mt_rand(1000, 9999));
        }

        $rows = [];
        $days = 21;

        for ($d = $days - 1; $d >= 0; $d--) {
            $date = Carbon::today()->subDays($d);

            // A gentle weekly rhythm with noise, busier on weekdays.
            $weekday = (int) $date->dayOfWeekIso;
            $base = $weekday >= 6 ? 46 : 78;
            $trend = (int) round(($days - $d) * 1.6);
            $views = max(18, $base + $trend + mt_rand(-14, 18));

            if ($d === 0) {
                $views = (int) round($views * 0.55);
            }

            for ($v = 0; $v < $views; $v++) {
                $path = $this->pick($paths);

                // Today's visits stop at the current minute: nothing in the
                // future, so "last seen" never reads "in 9 minutes".
                if ($d === 0) {
                    $elapsed = max(1, (int) Carbon::now()->diffInSeconds(Carbon::today(), true));
                    $stamp = Carbon::now()->subSeconds(mt_rand(0, $elapsed));
                } else {
                    $stamp = $date->copy()->setTime(mt_rand(6, 23), mt_rand(0, 59), mt_rand(0, 59));
                }

                $rows[] = [
                    'visitor_id' => $visitors[mt_rand(0, count($visitors) - 1)],
                    'user_id' => null,
                    'path' => $path,
                    'route_name' => null,
                    'country_code' => $countries[mt_rand(0, count($countries) - 1)],
                    'locale' => mt_rand(1, 10) <= 7 ? 'en' : 'ar',
                    'referrer' => mt_rand(1, 4) === 1 ? 'https://www.google.com/' : null,
                    'device' => mt_rand(1, 10) <= 6 ? 'mobile' : 'desktop',
                    'created_at' => $stamp,
                ];
            }
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            PageView::query()->insert($chunk);
        }

        $this->seedActivity();
    }

    /**
     * @param  array<int, array{0: string, 1: int}>  $paths
     */
    private function pick(array $paths): string
    {
        $total = array_sum(array_column($paths, 1));
        $roll = mt_rand(1, $total);

        foreach ($paths as [$path, $weight]) {
            $roll -= $weight;

            if ($roll <= 0) {
                return $path;
            }
        }

        return $paths[0][0];
    }

    private function seedActivity(): void
    {
        $admin = User::query()->where('email', 'admin@b2b.test')->first();
        $egp = Currency::query()->where('code', 'EGP')->first();
        $sar = Currency::query()->where('code', 'SAR')->first();
        $saudi = Country::query()->where('code', 'SA')->first();
        $turkiye = Country::query()->where('code', 'TR')->first();
        $category = Category::query()->whereNotNull('parent_id')->orderBy('id')->first();

        $entries = [
            [7, 'country.updated', $saudi, 'Saudi Arabia opened for buying and selling.'],
            [6, 'currency.updated', $egp, 'Egyptian pound rate set to 48.500000 per USD.'],
            [5, 'category.updated', $category, 'Trade line "'.($category->name ?? 'Crafts').'" repositioned in the catalogue.'],
            [4, 'country.updated', $turkiye, 'Türkiye registration switched on.'],
            [3, 'currency.updated', $sar, 'Saudi riyal rate set to 3.750000 per USD.'],
            [2, 'country.updated', $saudi, 'Saudi Arabia confirmed as an open market.'],
            [1, 'category.updated', $category, 'Trade line "'.($category->name ?? 'Crafts').'" description updated.'],
        ];

        foreach ($entries as [$daysAgo, $event, $subject, $description]) {
            ActivityLog::query()->insert([
                'user_id' => $admin?->id,
                'event' => $event,
                'description' => $description,
                'subject_type' => $subject ? $subject->getMorphClass() : null,
                'subject_id' => $subject?->getKey(),
                'properties' => null,
                'ip' => '127.0.0.1',
                'created_at' => Carbon::now()->subDays($daysAgo)->setTime(mt_rand(8, 19), mt_rand(0, 59)),
            ]);
        }
    }
}
