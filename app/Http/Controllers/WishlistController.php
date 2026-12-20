<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $products = Product::withPriceStats()
            ->join('wishlists', 'wishlists.product_id', '=', 'products.id')
            ->where('wishlists.user_id', $userId)
            ->where('products.is_active', true)
            ->orderByDesc('wishlists.id')
            ->get();

        $wishlistIds = $products->pluck('id')->map(fn ($v) => (int) $v)->all();
        $pageTitle = 'My wishlist';

        return view('wishlist', compact('products', 'wishlistIds', 'pageTitle'));
    }
}
