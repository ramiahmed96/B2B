<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    /**
     * Persist an explicit language choice: on the account when signed in,
     * in the session for guests.
     */
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (! array_key_exists($locale, config('b2b.locales'))) {
            return back();
        }

        $request->session()->put('locale', $locale);

        if ($request->user() !== null) {
            $request->user()->forceFill(['locale' => $locale])->save();
        }

        app()->setLocale($locale);

        return back();
    }
}
