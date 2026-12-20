<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $catSlug = trim((string) $request->query('cat', ''));
        $gender = (string) $request->query('gender', '');
        $q = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $min = max(0, (float) $request->query('min', 0));
        $max = max(0, (float) $request->query('max', 0));
        $sort = (string) $request->query('sort', 'featured');

        $currentCat = null;
        $query = Product::withPriceStats()->where('products.is_active', true);

        if ($catSlug !== '') {
            $currentCat = Category::where('slug', $catSlug)->where('is_active', true)->first();
            if ($currentCat) {
                $query->where('products.category_id', $currentCat->id);
            }
        }
        if (in_array($gender, ['men', 'women', 'unisex'], true)) {
            $query->where('products.gender', $gender);
        }
        if ($q !== '') {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
            $like = '%' . $escaped . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('products.name', 'like', $like)
                    ->orWhere('products.short_desc', 'like', $like)
                    ->orWhere('products.notes_top', 'like', $like)
                    ->orWhere('products.notes_heart', 'like', $like)
                    ->orWhere('products.notes_base', 'like', $like);
            });
        }

        if ($min > 0) {
            $query->having('min_price', '>=', $min);
        }
        if ($max > 0) {
            $query->having('min_price', '<=', $max);
        }

        match ($sort) {
            'price_asc' => $query->orderBy('min_price'),
            'price_desc' => $query->orderByDesc('min_price'),
            'new' => $query->orderByDesc('products.created_at')->orderByDesc('products.id'),
            'name' => $query->orderBy('products.name'),
            'featured' => $query->orderByDesc('products.is_featured')->orderByDesc('products.id'),
            default => $query->orderByDesc('products.id'),
        };

        $products = $query->paginate(12)->withQueryString();
        $cats = Category::where('is_active', true)->orderBy('sort_order')->get(['name', 'slug']);
        $wishlistIds = wishlist_ids();

        $title = $currentCat ? $currentCat->name : ($q !== '' ? 'Search: ' . $q : 'All Perfumes');
        $pageTitle = $title;

        return view('shop', compact(
            'products', 'cats', 'currentCat', 'catSlug', 'gender',
            'q', 'min', 'max', 'sort', 'title', 'pageTitle', 'wishlistIds'
        ));
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'variants'])->where('slug', $slug)->where('is_active', true)->first();
        if (!$product) {
            abort(404);
        }

        $variants = $product->variants;
        $first = $variants->firstWhere('stock', '>', 0) ?? $variants->first();

        $reviews = Review::with('user')
            ->where('product_id', $product->id)
            ->where('is_approved', true)
            ->orderByDesc('id')
            ->get();
        $avg = $reviews->count() ? $reviews->avg('rating') : 0;

        $related = Product::withPriceStats()
            ->where('is_active', true)
            ->where('id', '<>', $product->id)
            ->where(function ($sub) use ($product) {
                $sub->where('category_id', $product->category_id)
                    ->orWhere('gender', $product->gender);
            })
            ->inRandomOrder()
            ->limit(4)
            ->get();

        $wishlistIds = wishlist_ids();
        $wished = in_array((int) $product->id, $wishlistIds, true);
        $pageTitle = $product->name;
        $metaDesc = $product->short_desc;

        return view('product', compact(
            'product', 'variants', 'first', 'reviews', 'avg',
            'related', 'wishlistIds', 'wished', 'pageTitle', 'metaDesc'
        ));
    }

    public function submitReview(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'rating' => (int) $request->input('rating'),
            'comment' => trim($request->input('comment')),
            'is_approved' => false,
            'created_at' => now(),
        ]);

        return redirect()->route('product.show', $product->slug)
            ->with('success', 'Thanks! Your review will appear after approval.');
    }
}
