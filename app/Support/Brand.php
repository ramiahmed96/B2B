<?php

namespace App\Support;

use App\Models\Country;

/**
 * The marketplace wordmark plus the country it is trading as.
 *
 * "Exshad" is the brand word; the suffix follows the country the visitor picked
 * in the tab bar, so the site reads "Exshad EG" in English and "Exshad مصر" in
 * Arabic. The Arabic wordmark is a single config value, so switching to an
 * Arabic brand word later is a one-line change.
 */
class Brand
{
    public static function word(): string
    {
        return app()->getLocale() === 'ar'
            ? (string) config('b2b.brand.name_ar', config('b2b.brand.name'))
            : (string) config('b2b.brand.name');
    }

    public static function name(): string
    {
        $country = self::country();

        if ($country === null) {
            return self::word();
        }

        return trim(self::word().' '.self::suffix($country));
    }

    public static function mark(): string
    {
        return (string) config('b2b.brand.mark');
    }

    private static function suffix(Country $country): string
    {
        return app()->getLocale() === 'ar' ? $country->label() : $country->code;
    }

    private static function country(): ?Country
    {
        $code = session('country_code');

        if (filled($code)) {
            $country = Country::query()->where('code', $code)->first();

            if ($country !== null) {
                return $country;
            }
        }

        return Country::default();
    }
}
