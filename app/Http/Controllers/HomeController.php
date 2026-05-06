<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Service;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->take(6)
            ->get();

        $featuredServices = Service::where('is_featured', true)
            ->where('is_active', true)
            ->take(6)
            ->get();

        $categories = Category::all();

        return view('home', compact('featuredProducts', 'featuredServices', 'categories'));
    }
}