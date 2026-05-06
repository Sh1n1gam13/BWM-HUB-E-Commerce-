<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Category;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)
            ->with('category')
            ->paginate(12);

        $categories = Category::where('type', 'service')->get();

        return view('services.index', compact('services', 'categories'));
    }

    public function show($slug)
    {
        $service = Service::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $related = Service::where('category_id', $service->category_id)
            ->where('id', '!=', $service->id)
            ->take(4)
            ->get();

        return view('services.show', compact('service', 'related'));
    }
}