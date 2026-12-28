<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Country;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Public listing with the filters a buyer reaches for first: text, trade
     * line and supplier country.
     */
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'category' => (string) $request->query('category', ''),
            'country' => (string) $request->query('country', ''),
        ];

        $category = null;
        if ($filters['category'] !== '') {
            $category = Category::query()->where('slug', $filters['category'])->first();

            if ($category === null) {
                $filters['category'] = '';
            }
        }

        $tradingCountry = $request->session()->get('country_code') ?? Country::default()?->code;

        $products = Product::query()
            ->published()
            ->shipsTo($tradingCountry)
            ->with(['category.parent', 'supplier.country'])
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $term = '%'.$filters['q'].'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhereHas('supplier', fn ($s) => $s->where('name', 'like', $term));
                });
            })
            ->when($category !== null, function ($query) use ($category) {
                $ids = $category->children()->pluck('id')->push($category->id)->all();
                $query->whereIn('category_id', $ids);
            })
            ->when($filters['country'] !== '', function ($query) use ($filters) {
                $query->whereHas('supplier.country', fn ($c) => $c->where('code', $filters['country']));
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(24)
            ->withQueryString();

        return view('public.products.index', [
            'products' => $products,
            'categories' => Category::query()->active()->roots()->ordered()->get(),
            'countries' => Country::query()->active()->ordered()->get(),
            'filters' => $filters,
            'activeCategory' => $category,
            'tradingCountry' => $tradingCountry,
        ]);
    }

    /**
     * The page a buyer lands on from a card: the product, who supplies it, and
     * where it can actually be shipped with the lead time per destination.
     */
    public function show(Product $product): View
    {
        abort_unless($product->status === 'published', 404);

        $product->load(['category.parent', 'supplier.country', 'destinations.country']);

        $siblings = Product::query()
            ->published()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->with(['category.parent', 'supplier.country'])
            ->limit(3)
            ->get();

        return view('public.products.show', [
            'product' => $product,
            'destinations' => $product->destinations,
            'siblings' => $siblings,
        ]);
    }
}
