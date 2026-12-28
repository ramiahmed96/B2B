<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Country;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('public.home', [
            'categories' => Category::tree(),
            'countryCount' => Country::query()->active()->count(),
        ]);
    }
}
