<?php

return [
    /*
    | Default trading country (ISO 3166-1 alpha-2). Egypt ships as the default;
    | admins can change the flag on the countries table at runtime.
    */
    'default_country' => env('B2B_DEFAULT_COUNTRY', 'EG'),

    // Locales the marketplace ships with. Keys are ISO 639-1 codes.
    'locales' => [
        'en' => ['label' => 'English', 'native' => 'English', 'dir' => 'ltr'],
        'ar' => ['label' => 'Arabic', 'native' => 'العربية', 'dir' => 'rtl'],
    ],

    /*
    | The whole brand lives here. Renaming the marketplace means editing the name
    | and the mark below (or APP_NAME / B2B_BRAND_MARK in .env) and nothing else.
    */
    'brand' => [
        // The wordmark and the logo monogram. The country suffix is appended at
        // render time from the trading country the visitor selected.
        'name' => env('APP_NAME', 'Exshad'),
        'name_ar' => env('B2B_BRAND_NAME_AR', 'Exshad'),
        'mark' => env('B2B_BRAND_MARK', 'EX'),
        'tagline_key' => 'ui.brand.tagline',
    ],

    'currency' => [
        // Prices are stored in this currency; everything else is a display rate.
        'base' => env('B2B_BASE_CURRENCY', 'USD'),
    ],

    'pagination' => [
        'admin' => 15,
        'public' => 24,
    ],

    'features' => [
        'email_verification' => (bool) env('B2B_REQUIRE_EMAIL_VERIFICATION', true),
        'country_switching' => true,
    ],

    // Roles seeded by DatabaseSeeder. Order matters: first is the highest.
    'roles' => [
        'super-admin' => 'Full control, including roles and country access.',
        'admin' => 'Operational control of the marketplace.',
        'moderator' => 'Reviews listings, RFQs and disputes.',
        'vendor' => 'Sells: business profile, catalogue, quotes.',
        'buyer' => 'Buys: RFQs, orders, messages.',
    ],
];
