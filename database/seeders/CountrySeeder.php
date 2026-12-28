<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Egypt is the marketplace default. The rest are the trade partners an
     * Egyptian importer/exporter deals with most, plus the wider MENA region.
     */
    public function run(): void
    {
        $default = config('b2b.default_country', 'EG');

        $countries = [
            ['EG', 'Egypt', 'مصر', '+20', 'EGP', '🇪🇬'],
            ['SA', 'Saudi Arabia', 'السعودية', '+966', 'SAR', '🇸🇦'],
            ['AE', 'United Arab Emirates', 'الإمارات', '+971', 'AED', '🇦🇪'],
            ['KW', 'Kuwait', 'الكويت', '+965', 'KWD', '🇰🇼'],
            ['QA', 'Qatar', 'قطر', '+974', 'QAR', '🇶🇦'],
            ['BH', 'Bahrain', 'البحرين', '+973', 'BHD', '🇧🇭'],
            ['OM', 'Oman', 'عُمان', '+968', 'OMR', '🇴🇲'],
            ['JO', 'Jordan', 'الأردن', '+962', 'JOD', '🇯🇴'],
            ['LB', 'Lebanon', 'لبنان', '+961', 'LBP', '🇱🇧'],
            ['IQ', 'Iraq', 'العراق', '+964', 'IQD', '🇮🇶'],
            ['LY', 'Libya', 'ليبيا', '+218', 'LYD', '🇱🇾'],
            ['SD', 'Sudan', 'السودان', '+249', 'SDG', '🇸🇩'],
            ['TN', 'Tunisia', 'تونس', '+216', 'TND', '🇹🇳'],
            ['DZ', 'Algeria', 'الجزائر', '+213', 'DZD', '🇩🇿'],
            ['MA', 'Morocco', 'المغرب', '+212', 'MAD', '🇲🇦'],
            ['TR', 'Türkiye', 'Türkiye', '+90', 'TRY', '🇹🇷'],
            ['IT', 'Italy', 'Italia', '+39', 'EUR', '🇮🇹'],
            ['ES', 'Spain', 'España', '+34', 'EUR', '🇪🇸'],
            ['FR', 'France', 'France', '+33', 'EUR', '🇫🇷'],
            ['DE', 'Germany', 'Deutschland', '+49', 'EUR', '🇩🇪'],
            ['NL', 'Netherlands', 'Nederland', '+31', 'EUR', '🇳🇱'],
            ['GB', 'United Kingdom', 'United Kingdom', '+44', 'GBP', '🇬🇧'],
            ['GR', 'Greece', 'Ελλάδα', '+30', 'EUR', '🇬🇷'],
            ['RU', 'Russia', 'Россия', '+7', 'RUB', '🇷🇺'],
            ['UA', 'Ukraine', 'Україна', '+380', 'UAH', '🇺🇦'],
            ['CN', 'China', '中国', '+86', 'CNY', '🇨🇳'],
            ['IN', 'India', 'भारत', '+91', 'INR', '🇮🇳'],
            ['PK', 'Pakistan', 'پاکستان', '+92', 'PKR', '🇵🇰'],
            ['BD', 'Bangladesh', 'বাংলাদেশ', '+880', 'BDT', '🇧🇩'],
            ['VN', 'Vietnam', 'Việt Nam', '+84', 'VND', '🇻🇳'],
            ['ID', 'Indonesia', 'Indonesia', '+62', 'IDR', '🇮🇩'],
            ['MY', 'Malaysia', 'Malaysia', '+60', 'MYR', '🇲🇾'],
            ['JP', 'Japan', '日本', '+81', 'JPY', '🇯🇵'],
            ['KR', 'South Korea', '대한민국', '+82', 'KRW', '🇰🇷'],
            ['US', 'United States', 'United States', '+1', 'USD', '🇺🇸'],
            ['CA', 'Canada', 'Canada', '+1', 'CAD', '🇨🇦'],
            ['BR', 'Brazil', 'Brasil', '+55', 'BRL', '🇧🇷'],
            ['AR', 'Argentina', 'Argentina', '+54', 'ARS', '🇦🇷'],
            ['ZA', 'South Africa', 'South Africa', '+27', 'ZAR', '🇿🇦'],
            ['KE', 'Kenya', 'Kenya', '+254', 'KES', '🇰🇪'],
            ['NG', 'Nigeria', 'Nigeria', '+234', 'NGN', '🇳🇬'],
            ['ET', 'Ethiopia', 'ኢትዮጵያ', '+251', 'ETB', '🇪🇹'],
            ['GH', 'Ghana', 'Ghana', '+233', 'GHS', '🇬🇭'],
            ['AU', 'Australia', 'Australia', '+61', 'AUD', '🇦🇺'],
        ];

        // Access defaults for every market, decided once and covered by
        // CountryAccessTest: a new market is open for registration and buying,
        // and open for selling too. The real gate on selling is supplier
        // verification, not the country flag, so the flag does not pretend to
        // do that work. Egypt is the default market and is open on all three.
        foreach ($countries as $position => [$code, $name, $native, $dial, $currency, $flag]) {
            Country::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'native_name' => $native,
                    'dial_code' => $dial,
                    'currency_code' => $currency,
                    'flag_emoji' => $flag,
                    'is_default' => $code === $default,
                    'is_active' => true,
                    'allows_registration' => true,
                    'allows_buying' => true,
                    'allows_selling' => true,
                    'position' => $position,
                ],
            );
        }
    }
}
