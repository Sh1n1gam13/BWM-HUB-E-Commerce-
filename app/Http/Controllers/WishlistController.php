<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlistItems = Wishlist::where('user_id', auth()->id())
            ->with('wishlistable')
            ->get();
        return view('wishlist.index', compact('wishlistItems'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'type' => 'required|in:product,service',
            'id' => 'required|integer',
        ]);

        $type = $request->type;

        if ($type === 'product') {
            $item = Product::findOrFail($request->id);
        } else {
            $item = Service::findOrFail($request->id);
        }

        $existing = Wishlist::where('user_id', auth()->id())
            ->where('wishlistable_type', get_class($item))
            ->where('wishlistable_id', $item->id)
            ->first();

        if ($existing) {
            return back()->with('info', 'Already in your wishlist!');
        }

        Wishlist::create([
            'user_id' => auth()->id(),
            'wishlistable_type' => get_class($item),
            'wishlistable_id' => $item->id,
        ]);

        return back()->with('success', '❤️ Added to wishlist!');
    }

    public function remove($id)
    {
        $item = Wishlist::where('user_id', auth()->id())->findOrFail($id);
        $item->delete();
        return back()->with('success', 'Removed from wishlist!');
    }
}