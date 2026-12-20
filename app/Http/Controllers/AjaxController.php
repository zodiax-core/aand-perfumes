<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AjaxController extends Controller
{
    public function cart(Request $request)
    {
        $action = (string) $request->input('action', '');
        $vid = (int) $request->input('variant_id', 0);
        $qty = max(1, (int) $request->input('qty', 1));
        $cart = cart_get();

        $stockOf = function (int $id): ?int {
            $v = ProductVariant::where('id', $id)
                ->whereHas('product', fn ($q) => $q->where('is_active', true))
                ->first();
            return $v ? (int) $v->stock : null;
        };

        if ($action === 'add') {
            $stock = $stockOf($vid);
            if ($stock === null) {
                return response()->json(['ok' => false, 'msg' => 'Product not found.'], 404);
            }
            $new = ($cart[$vid] ?? 0) + $qty;
            if ($new > $stock) {
                return response()->json(['ok' => false, 'msg' => "Only $stock left in stock."], 422);
            }
            $cart[$vid] = $new;
            cart_set($cart);
            return response()->json(['ok' => true, 'count' => cart_count(), 'msg' => 'Added to cart']);
        }

        if ($action === 'update') {
            $stock = $stockOf($vid);
            if ($stock === null) {
                unset($cart[$vid]);
                cart_set($cart);
                return response()->json(['ok' => true, 'count' => cart_count()]);
            }
            if ($qty > $stock) {
                return response()->json(['ok' => false, 'msg' => "Only $stock left in stock."], 422);
            }
            $cart[$vid] = $qty;
            cart_set($cart);
            return response()->json(['ok' => true, 'count' => cart_count()]);
        }

        if ($action === 'remove') {
            unset($cart[$vid]);
            cart_set($cart);
            return response()->json(['ok' => true, 'count' => cart_count()]);
        }

        return response()->json(['ok' => false, 'msg' => 'Bad request'], 400);
    }

    public function wishlist(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->is_active) {
            return response()->json(['ok' => false, 'login' => true, 'msg' => 'Please log in to use your wishlist.'], 401);
        }

        $pid = (int) $request->input('product_id', 0);
        $existing = Wishlist::where('user_id', $user->id)->where('product_id', $pid)->first();
        if ($existing) {
            $existing->delete();
            return response()->json(['ok' => true, 'on' => false, 'msg' => 'Removed from wishlist']);
        }

        if (!Product::where('id', $pid)->exists()) {
            return response()->json(['ok' => false, 'msg' => 'Product not found'], 404);
        }

        Wishlist::create(['user_id' => $user->id, 'product_id' => $pid]);
        return response()->json(['ok' => true, 'on' => true, 'msg' => 'Added to wishlist']);
    }

    public function newsletter(Request $request)
    {
        $email = trim((string) $request->input('email', ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['ok' => false, 'msg' => 'Please enter a valid email.'], 422);
        }

        Newsletter::firstOrCreate(['email' => $email], ['created_at' => now()]);
        return response()->json(['ok' => true, 'msg' => 'Thanks for subscribing!']);
    }
}
