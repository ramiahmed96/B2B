<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Country;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('public.home', [
            'categories' => Category::tree(),
            'countryCount' => Country::query()->active()->count(),
            'products' => Product::query()
                ->published()
                ->with(['category.parent', 'supplier.country'])
                ->orderByDesc('is_featured')
                ->latest()
                ->limit(12)
                ->get(),
            'productCount' => Product::query()->published()->count(),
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
