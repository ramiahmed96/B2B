<?php

namespace App\Http\Middleware;

use App\Models\Category;
use App\Models\Country;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentCountry
{
    /**
     * Resolve the visitor's trading country: session choice first, then the
     * marketplace default (Egypt unless an admin changes it).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $code = $request->session()->get('country_code');

        $country = $code ? Country::query()->active()->where('code', $code)->first() : null;

        if ($country === null) {
            $country = Country::default();
            if ($country !== null) {
                $request->session()->put('country_code', $country->code);
            }
        }

        View::share('currentCountry', $country);
        View::share('navCategories', Category::tree());
        View::share('navCountries', \App\Models\Country::query()->active()->ordered()->get());
        View::share('navCurrencies', \App\Models\Currency::query()->enabled()->ordered()->get());
        View::share('activeCountries', Country::query()->active()->ordered()->get());

        return $next($request);
    }
}
