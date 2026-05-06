<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:product,service',
            'id' => 'required|integer',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        if ($request->type === 'product') {
            $item = Product::findOrFail($request->id);
        } else {
            $item = Service::findOrFail($request->id);
        }

        Review::create([
            'user_id' => auth()->id(),
            'reviewable_type' => get_class($item),
            'reviewable_id' => $item->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => false,
        ]);

        return back()->with('success', '⭐ Review submitted! It will appear after approval.');
    }
}