<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    /**
     * Switch the display currency. Prices are stored in the base currency and
     * converted with each currency's rate, so this re-prices the whole site.
     */
    public function select(Request $request): RedirectResponse
    {
        $code = strtoupper((string) $request->input('code', ''));
        $currency = Currency::query()->enabled()->where('code', $code)->first();

        if ($currency === null) {
            return back()->with('status', __('ui.currency.unavailable'));
        }

        $request->session()->put('currency_code', $currency->code);

        return back()->with('status', __('ui.currency.switched', ['currency' => $currency->label()]));
    }
}
