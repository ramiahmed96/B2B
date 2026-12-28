<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TrackVisits
{
    public const COOKIE = 'exshad_visitor';

    /**
     * Paths that are not part of the public marketplace: the control room,
     * Livewire's own endpoint and framework health checks.
     */
    private const SKIP = ['admin', 'livewire', 'up', 'api'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldTrack($request, $response)) {
            return $response;
        }

        try {
            $visitorId = $request->cookie(self::COOKIE);

            if (! is_string($visitorId) || strlen($visitorId) < 16) {
                $visitorId = (string) Str::uuid();

                $response->headers->setCookie(cookie(
                    name: self::COOKIE,
                    value: $visitorId,
                    minutes: 60 * 24 * 365,
                    path: '/',
                    secure: $request->isSecure(),
                    httpOnly: true,
                    raw: false,
                    sameSite: 'lax',
                ));
            }

            $path = '/'.ltrim($request->path(), '/');

            PageView::create([
                'visitor_id' => $visitorId,
                'user_id' => $request->user()?->getKey(),
                'path' => mb_substr($path, 0, 250),
                'route_name' => $request->route()?->getName(),
                'country_code' => $request->session()->get('country_code'),
                'locale' => app()->getLocale(),
                'referrer' => $this->referrer($request),
                'device' => $this->device($request),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // A visit must never break a page.
            report($e);
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200) {
            return false;
        }

        if ($request->ajax() || $request->hasHeader('X-Livewire')) {
            return false;
        }

        $path = trim($request->path(), '/');

        foreach (self::SKIP as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                return false;
            }
        }

        if (str_contains($path, '.')) {
            return false;
        }

        $agent = strtolower((string) $request->userAgent());

        if ($agent === '' || preg_match('/bot|crawl|spider|slurp|curl|wget|python-requests|facebookexternalhit|monitor/', $agent) === 1) {
            return false;
        }

        if ($request->header('DNT') === '1' || $request->header('Sec-GPC') === '1') {
            return false;
        }

        return true;
    }

    private function referrer(Request $request): ?string
    {
        $referrer = $request->headers->get('referer');

        if (! is_string($referrer) || $referrer === '') {
            return null;
        }

        $host = parse_url($referrer, PHP_URL_HOST);

        if ($host === null || $host === $request->getHost()) {
            return null;
        }

        return mb_substr($referrer, 0, 250);
    }

    private function device(Request $request): string
    {
        return preg_match('/mobile|android|iphone|ipad/i', (string) $request->userAgent()) === 1 ? 'mobile' : 'desktop';
    }
}
