<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Livewire\Admin\Analytics\Index as AdminAnalytics;
use App\Livewire\Admin\Commercial\Index as AdminCommercial;
use App\Livewire\Admin\Categories\Index as AdminCategories;
use App\Livewire\Admin\Countries\Index as AdminCountries;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\Products\Index as AdminProducts;
use App\Livewire\Admin\Users\Index as AdminUsers;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public marketplace
|--------------------------------------------------------------------------
| Anyone can browse: products, vendors and categories will be public as the
| later phases land. Registration is open but gated per country.
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/media/product/{product}.svg', ProductImageController::class)->name('product.image');
// The quote spine: a buyer asks, the supplier answers, the buyer accepts.
// All of it needs an account, so a guest is sent to sign in first.
Route::middleware(['auth', 'verified', 'capability:buy'])->group(function () {
    Route::get('/rfq/{product:slug}', \App\Livewire\Public\Quotes\RequestQuote::class)->name('rfq.create');
    Route::get('/account/quotes', \App\Livewire\Public\Quotes\BuyerIndex::class)->name('account.quotes');
    Route::get('/account/orders', \App\Livewire\Public\Orders\Index::class)->name('account.orders');
    Route::get('/account/orders/{order}', \App\Livewire\Public\Orders\Show::class)->name('account.orders.show');
});

Route::middleware(['auth', 'verified', 'capability:sell'])->group(function () {
    Route::get('/selling/quotes', \App\Livewire\Public\Quotes\SupplierIndex::class)->name('selling.quotes');
});
Route::post('/country/{code}', [CountryController::class, 'switch'])->name('country.switch');
Route::post('/country', [CountryController::class, 'select'])->name('country.select');
Route::post('/currency', [\App\Http\Controllers\CurrencyController::class, 'select'])->name('currency.select');
Route::post('/locale/{locale}', [\App\Http\Controllers\LocaleController::class, 'switch'])->name('locale.switch');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('/account', fn () => view('public.account'))->name('account');

    Route::middleware('capability:buy')->group(function () {
        Route::get('/buying', fn () => view('public.workspace.buying'))->name('workspace.buying');
    });

    Route::middleware('capability:sell')->group(function () {
        Route::get('/selling', fn () => view('public.workspace.selling'))->name('workspace.selling');
    });
});

/*
|--------------------------------------------------------------------------
| Admin dashboard
|--------------------------------------------------------------------------
| Every screen is a Livewire component rendered inside the admin shell.
| Access is checked by role, then refined per action by permission.
*/
Route::middleware(['auth', 'verified', 'role:super-admin|admin|moderator'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', AdminDashboard::class)->name('dashboard');
        Route::get('/analytics', AdminAnalytics::class)
            ->middleware('role:super-admin|admin')
            ->name('analytics');
        Route::get('/products', AdminProducts::class)
            ->middleware('permission:products.moderate')
            ->name('products');
        Route::get('/commercial', AdminCommercial::class)
            ->middleware('role:super-admin|admin')
            ->name('commercial');
        Route::get('/countries', AdminCountries::class)
            ->middleware('role:super-admin|admin')
            ->name('countries');
        Route::get('/currencies', \App\Livewire\Admin\Currencies\Index::class)
            ->middleware('role:super-admin|admin')
            ->name('currencies');
        Route::get('/categories', AdminCategories::class)
            ->middleware('permission:categories.manage')
            ->name('categories');
        Route::get('/users', AdminUsers::class)
            ->middleware('role:super-admin|admin')
            ->name('users');
    });
