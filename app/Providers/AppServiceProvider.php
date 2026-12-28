<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // The design system ships its own pagination markup (no Tailwind build).
        Paginator::defaultView('pagination.b2b');
        Paginator::defaultSimpleView('pagination.b2b');
    }
}
