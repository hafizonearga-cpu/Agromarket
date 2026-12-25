<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'categories' => Category::withCount(['products' => fn ($q) => $q->available()])->get(),
            'latest' => Product::available()->with('seller')->latest('id')->take(4)->get(),
            'featured' => Product::available()->with('seller')->where('is_featured', true)->take(4)->get(),
        ]);
    }

    public function about()
    {
        return view('about');
    }
}
