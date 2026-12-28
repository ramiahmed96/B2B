<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Locale order: an explicit choice (account, then session for guests),
     * then the browser's Accept-Language, then the app default.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('b2b.locales', ['en' => 'English']));

        $locale = $request->user()?->locale
            ?: $request->session()->get('locale')
            ?: $this->fromBrowser($request, $supported)
            ?: config('app.locale', 'en');

        if (! in_array($locale, $supported, true)) {
            $locale = config('app.locale', 'en');
        }

        app()->setLocale($locale);
        $request->session()->put('locale', $locale);

        return $next($request);
    }

    /**
     * Pick the first supported language the browser asks for.
     *
     * @param  array<int, string>  $supported
     */
    private function fromBrowser(Request $request, array $supported): ?string
    {
        $header = (string) $request->header('Accept-Language', '');

        if ($header === '') {
            return null;
        }

        $candidates = [];

        foreach (explode(',', $header) as $part) {
            $bits = explode(';', trim($part));
            $tag = strtolower(trim($bits[0]));
            $quality = 1.0;

            foreach (array_slice($bits, 1) as $parameter) {
                if (str_starts_with(trim($parameter), 'q=')) {
                    $quality = (float) substr(trim($parameter), 2);
                }
            }

            if ($tag !== '') {
                $candidates[$tag] = $quality;
            }
        }

        arsort($candidates);

        foreach (array_keys($candidates) as $tag) {
            $short = substr($tag, 0, 2);

            if (in_array($short, $supported, true)) {
                return $short;
            }
        }

        return null;
    }
}
