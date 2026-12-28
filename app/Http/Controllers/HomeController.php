<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Country;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $tradingCountry = $request->session()->get('country_code') ?? Country::default()?->code;

        return view('public.home', [
            'tradingCountry' => $tradingCountry,
            'categories' => Category::tree(),
            'countryCount' => Country::query()->active()->count(),
            'products' => Product::query()
                ->published()
                ->shipsTo($tradingCountry)
                ->with(['category.parent', 'supplier.country'])
                ->orderByDesc('is_featured')
                ->latest()
                ->limit(12)
                ->get(),
            'productCount' => Product::query()->published()->shipsTo($tradingCountry)->count(),
            'suppliers' => Supplier::query()
                ->verified()
                ->with('country')
                ->withCount('products')
                ->orderByDesc('years_trading')
                ->limit(6)
                ->get(),
            'supplierCount' => Supplier::query()->count(),
            'verifiedSupplierCount' => Supplier::query()->verified()->count(),
        ]);
    }
}
