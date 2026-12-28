<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCapability
{
    /**
     * Gate an area on a capability, not on a single role: an account that can
     * both buy and sell reaches both areas with the same login.
     */
    public function handle(Request $request, Closure $next, string $capability): Response
    {
        $user = $request->user();

        abort_if($user === null, 403);

        $allowed = match ($capability) {
            'sell' => $user->canSell(),
            'buy' => $user->canBuy(),
            default => false,
        };

        abort_unless($allowed, 403);

        return $next($request);
    }
}
