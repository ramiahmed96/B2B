<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Switch the trading country shown across the marketplace.
     */
    public function switch(Request $request, string $code): RedirectResponse
    {
        $country = Country::query()->active()->where('code', strtoupper($code))->first();

        if ($country === null) {
            return back()->with('status', 'That country is not available on the marketplace right now.');
        }

        $request->session()->put('country_code', $country->code);

        if ($request->user() !== null && $request->user()->country_id === null) {
            $request->user()->update(['country_id' => $country->id]);
        }

        return back()->with('status', 'Trading country set to '.$country->name.'.');
    }

    /**
     * Same switch, driven by the country control in the tab bar.
     */
    public function select(Request $request): RedirectResponse
    {
        $code = strtoupper((string) $request->input('code', ''));

        return $this->switch($request, $code);
    }
}
