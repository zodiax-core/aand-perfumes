<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $items = cart_items();
        $validIds = array_column($items, 'id');
        $cart = cart_get();
        $changed = false;
        foreach (array_keys($cart) as $k) {
            if (!in_array((int) $k, $validIds, true)) {
                unset($cart[$k]);
                $changed = true;
            }
        }
        if ($changed) {
            cart_set($cart);
        }

        $sub = array_sum(array_column($items, 'line'));
        $coupon = null;
        if (session('coupon')) {
            [$coupon, $err] = find_coupon(session('coupon'), $sub);
            if (!$coupon) {
                session()->forget('coupon');
                session()->flash('error', $err);
            }
        }
        $totals = cart_totals($items, $coupon);
        $pageTitle = 'Your Cart';

        return view('cart', compact('items', 'coupon', 'totals', 'pageTitle'));
    }

    public function applyCoupon(Request $request)
    {
        $items = cart_items();
        $sub = array_sum(array_column($items, 'line'));
        [$coupon, $err] = find_coupon((string) $request->input('code', ''), $sub);
        if ($coupon) {
            session(['coupon' => $coupon->code]);
            return redirect()->route('cart')->with('success', 'Coupon applied.');
        }
        return redirect()->route('cart')->with('error', $err ?: 'Enter a coupon code.');
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return redirect()->route('cart');
    }

    public function checkoutForm()
    {
        $items = cart_items();
        if (!$items) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $sub = array_sum(array_column($items, 'line'));
        $coupon = null;
        if (session('coupon')) {
            [$coupon] = find_coupon(session('coupon'), $sub);
            if (!$coupon) {
                session()->forget('coupon');
            }
        }
        $totals = cart_totals($items, $coupon);

        $user = Auth::user();
        $def = [
            'name' => $user->name ?? '',
            'email' => $user->email ?? '',
            'phone' => $user->phone ?? '',
            'address' => '',
            'city' => '',
            'province' => '',
            'postal_code' => '',
        ];
        if ($user) {
            $firstAddr = $user->addresses()->first();
            if ($firstAddr) {
                $def = array_merge($def, [
                    'name' => $firstAddr->name,
                    'phone' => $firstAddr->phone,
                    'address' => $firstAddr->address,
                    'city' => $firstAddr->city,
                    'province' => $firstAddr->province ?? '',
                    'postal_code' => $firstAddr->postal_code ?? '',
                ]);
            }
        }

        $pageTitle = 'Checkout';
        return view('checkout', compact('items', 'coupon', 'totals', 'def', 'pageTitle'));
    }

    public function placeOrder(Request $request)
    {
        $items = cart_items();
        if (!$items) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{10,18}$/'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:80'],
            'province' => ['nullable', 'string', 'max:80'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cod,bank'],
        ], [
            'phone.regex' => 'A valid phone number is required.',
        ]);

        $sub = array_sum(array_column($items, 'line'));
        $coupon = null;
        if (session('coupon')) {
            [$coupon] = find_coupon(session('coupon'), $sub);
        }
        $totals = cart_totals($items, $coupon);
        $user = Auth::user();

        try {
            $orderNo = DB::transaction(function () use ($items, $validated, $totals, $coupon, $user) {
                foreach ($items as $i) {
                    $variant = ProductVariant::where('id', $i['id'])->lockForUpdate()->first();
                    if (!$variant || $variant->stock < $i['qty']) {
                        throw new \RuntimeException($i['name'] . ' (' . $i['size_label'] . ') does not have enough stock.');
                    }
                }

                $orderNo = new_order_no();
                $order = Order::create([
                    'order_no' => $orderNo,
                    'user_id' => $user?->id,
                    'name' => trim($validated['name']),
                    'email' => trim($validated['email']),
                    'phone' => trim($validated['phone']),
                    'address' => trim($validated['address']),
                    'city' => trim($validated['city']),
                    'province' => trim((string) ($validated['province'] ?? '')),
                    'postal_code' => trim((string) ($validated['postal_code'] ?? '')),
                    'payment_method' => $validated['payment_method'],
                    'subtotal' => $totals['subtotal'],
                    'discount' => $totals['discount'],
                    'shipping' => $totals['shipping'],
                    'total' => $totals['total'],
                    'coupon_code' => $coupon?->code,
                    'notes' => trim((string) ($validated['notes'] ?? '')) ?: null,
                ]);

                foreach ($items as $i) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $i['product_id'],
                        'variant_id' => $i['id'],
                        'name' => $i['name'],
                        'size_label' => $i['size_label'],
                        'price' => $i['unit'],
                        'qty' => $i['qty'],
                        'line_total' => $i['line'],
                    ]);
                    adjust_stock($i['id'], -$i['qty'], 'Order placed', $orderNo);
                }

                if ($coupon) {
                    Coupon::where('id', $coupon->id)->increment('used_count');
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => 'pending',
                    'note' => 'Order placed by customer.',
                    'created_at' => now(),
                ]);

                if ($user && !$user->addresses()->exists()) {
                    Address::create([
                        'user_id' => $user->id,
                        'label' => 'Home',
                        'name' => trim($validated['name']),
                        'phone' => trim($validated['phone']),
                        'address' => trim($validated['address']),
                        'city' => trim($validated['city']),
                        'province' => trim((string) ($validated['province'] ?? '')),
                        'postal_code' => trim((string) ($validated['postal_code'] ?? '')),
                        'is_default' => true,
                    ]);
                }

                return $orderNo;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        cart_set([]);
        session()->forget('coupon');
        session(['last_order' => $orderNo]);

        return redirect()->route('order.success');
    }

    public function orderSuccess()
    {
        $no = session('last_order', '');
        $order = Order::with('items')->where('order_no', $no)->first();
        if (!$order) {
            return redirect()->route('home');
        }
        $pageTitle = 'Order placed';
        return view('order-success', compact('order', 'pageTitle'));
    }
}
