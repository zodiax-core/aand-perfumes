<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $cats = Category::where('is_active', true)
            ->withCount(['products as n' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        $featured = Product::with(['category:id,name,slug', 'variants' => fn ($q) => $q->orderBy('price')])
            ->withPriceStats()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $new = Product::withPriceStats()
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $reviews = Review::with(['user', 'product'])
            ->where('is_approved', true)
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $wishlistIds = wishlist_ids();

        return view('home', compact('banners', 'cats', 'featured', 'new', 'reviews', 'wishlistIds'));
    }
}
