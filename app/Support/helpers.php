<?php

use App\Models\Category;
use App\Models\Coupon;
use App\Models\InventoryLog;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

if (!function_exists('money')) {
    function money($amount): string
    {
        return 'Rs. ' . number_format((float) $amount, 0);
    }
}

if (!function_exists('setting')) {
    function setting(string $key, $default = ''): string
    {
        static $cache = null;
        if ($cache === null) {
            try {
                $cache = \Illuminate\Support\Facades\Cache::remember('site_settings', 300, fn () => Setting::pluck('v', 'k')->toArray());
            } catch (\Throwable $e) {
                $cache = [];
            }
        }
        return (string) ($cache[$key] ?? $default);
    }
}

if (!function_exists('clear_setting_cache')) {
    function clear_setting_cache(): void
    {
        \Illuminate\Support\Facades\Cache::forget('site_settings');
        \Illuminate\Support\Facades\Cache::forget('nav_categories');
        \Illuminate\Support\Facades\Cache::forget('nav_categories_arr');
    }
}

if (!function_exists('nav_categories')) {
    function nav_categories()
    {
        static $cats = null;
        if ($cats === null) {
            try {
                $rows = \Illuminate\Support\Facades\Cache::remember(
                    'nav_categories_arr',
                    300,
                    fn () => Category::where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('name')
                        ->get(['name', 'slug'])
                        ->map(fn ($c) => ['name' => $c->name, 'slug' => $c->slug])
                        ->all()
                );
                $cats = collect($rows)->map(fn ($r) => (object) $r);
            } catch (\Throwable $e) {
                $cats = collect();
            }
        }
        return $cats;
    }
}

if (!function_exists('icon')) {
    function icon(string $name, int $size = 20): string
    {
        static $paths = [
            'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
            'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
            'heart' => '<path d="M12 20s-7-4.4-9-9.2C1.6 7.3 3.7 4 7 4c2 0 3.5 1 5 3 1.5-2 3-3 5-3 3.3 0 5.4 3.3 4 6.8C19 15.600 12 20 12 20z"/>',
            'bag' => '<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6a3 3 0 016 0v2"/>',
            'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'close' => '<path d="M6 6l12 12M18 6L6 18"/>',
            'check' => '<path d="M5 12.500l4.500 4.500L19 7.500"/>',
            'truck' => '<path d="M2 6h11v10H2zM13 9h4l3 3v4h-7"/><circle cx="6.500" cy="17.500" r="1.800"/><circle cx="16.500" cy="17.500" r="1.800"/>',
            'cash' => '<rect x="3" y="6" width="18" height="12" rx="1.500"/><circle cx="12" cy="12" r="2.500"/>',
            'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'pin' => '<path d="M12 21s7-6.100 7-11a7 7 0 10-14 0c0 4.900 7 11 7 11z"/><circle cx="12" cy="10" r="2.500"/>',
            'shield' => '<path d="M12 3l8 3v6c0 4.500-3.400 8-8 9-4.600-1-8-4.500-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>',
            'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'image' => '<rect x="3" y="4" width="18" height="16" rx="1.500"/><circle cx="9" cy="10" r="1.800"/><path d="M21 17l-5-5-9 8"/>',
            'upload' => '<path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/>',
            'trash' => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
            'external' => '<path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 01-1 1H5a1 1 0 01-1-1V7a1 1 0 011-1h5"/>',
            'whatsapp' => '<path d="M4 20l1.300-4.200A8 8 0 1112 20a8 8 0 01-3.800-1L4 20z"/><path d="M9 9.500c0 3 2.500 5.500 5.500 5.500l1-1.500-2-1-1 .8c-.8-.4-1.600-1.200-2-2l.8-1-1-2L9 9.500z"/>',
        ];
        $d = $paths[$name] ?? '';
        return '<svg class="ic ic-' . e($name) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.500" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
    }
}

if (!function_exists('stars')) {
    function stars($n): string
    {
        $n = max(0, min(5, (int) round((float) $n)));
        $star = '<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="M12 2.500l2.900 6.100 6.600.9-4.800 4.600 1.200 6.600L12 17.500l-5.900 3.200 1.200-6.600L2.500 9.500l6.600-.9L12 2.500z"/></svg>';
        $out = '';
        for ($i = 1; $i <= 5; $i++) {
            $out .= '<span class="st ' . ($i <= $n ? 'on' : '') . '">' . $star . '</span>';
        }
        return '<span class="stars-row" role="img" aria-label="' . $n . ' out of 5">' . $out . '</span>';
    }
}

if (!function_exists('order_statuses')) {
    function order_statuses(): array
    {
        return [
            'pending' => 'Order Placed',
            'confirmed' => 'Confirmed',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'out_for_delivery' => 'Out for Delivery',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            'returned' => 'Returned',
        ];
    }
}

if (!function_exists('status_badge')) {
    function status_badge(string $s): string
    {
        $l = order_statuses()[$s] ?? $s;
        return '<span class="badge st-' . e($s) . '">' . e($l) . '</span>';
    }
}

if (!function_exists('store_badge')) {
    function store_badge(string $s): string
    {
        $l = ['pending' => 'Pending', 'delivered' => 'Delivered'][$s] ?? (order_statuses()[$s] ?? $s);
        return '<span class="badge st-' . e($s) . '">' . e($l) . '</span>';
    }
}

if (!function_exists('wishlist_ids')) {
    function wishlist_ids(): array
    {
        if (!Auth::check()) {
            return [];
        }
        return Wishlist::where('user_id', Auth::id())->pluck('product_id')->map(fn ($v) => (int) $v)->all();
    }
}

if (!function_exists('cart_get')) {
    function cart_get(): array
    {
        return session('cart', []);
    }
}

if (!function_exists('cart_set')) {
    function cart_set(array $cart): void
    {
        session(['cart' => $cart]);
    }
}

if (!function_exists('cart_count')) {
    function cart_count(): int
    {
        return (int) array_sum(cart_get());
    }
}

if (!function_exists('cart_items')) {
    function cart_items(): array
    {
        $cart = cart_get();
        if (!$cart) {
            return [];
        }
        $variants = ProductVariant::with('product')
            ->whereIn('id', array_keys($cart))
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->get();

        $items = [];
        foreach ($variants as $v) {
            $qty = (int) ($cart[$v->id] ?? 0);
            if ($qty <= 0) {
                continue;
            }
            $unit = $v->effectivePrice();
            $items[] = [
                'id' => $v->id,
                'product_id' => $v->product_id,
                'size_label' => $v->size_label,
                'price' => (float) $v->price,
                'sale_price' => $v->sale_price !== null ? (float) $v->sale_price : null,
                'stock' => (int) $v->stock,
                'sku' => $v->sku,
                'name' => $v->product->name,
                'slug' => $v->product->slug,
                'image' => $v->product->image,
                'color' => $v->product->color,
                'qty' => $qty,
                'unit' => $unit,
                'line' => $unit * $qty,
            ];
        }
        return $items;
    }
}

if (!function_exists('find_coupon')) {
    function find_coupon(string $code, float $subtotal): array
    {
        $code = strtoupper(trim($code));
        if ($code === '') {
            return [null, null];
        }
        $c = Coupon::where('code', $code)->where('is_active', true)->first();
        if (!$c) {
            return [null, 'Invalid coupon code.'];
        }
        if ($c->expires_at && $c->expires_at->format('Y-m-d') < date('Y-m-d')) {
            return [null, 'This coupon has expired.'];
        }
        if ($c->max_uses > 0 && $c->used_count >= $c->max_uses) {
            return [null, 'This coupon has reached its usage limit.'];
        }
        if ($subtotal < (float) $c->min_order) {
            return [null, 'Minimum order for this coupon is ' . money($c->min_order) . '.'];
        }
        return [$c, null];
    }
}

if (!function_exists('cart_totals')) {
    function cart_totals(array $items, ?Coupon $coupon = null): array
    {
        $sub = 0;
        foreach ($items as $i) {
            $sub += $i['line'];
        }
        $disc = 0;
        if ($coupon) {
            $disc = $coupon->type === 'percent'
                ? round($sub * (float) $coupon->value / 100)
                : min($sub, (float) $coupon->value);
        }
        $ship = 0;
        if ($sub > 0 && ($sub - $disc) < (float) setting('free_shipping_min', 5000)) {
            $ship = (float) setting('shipping_fee', 250);
        }
        return [
            'subtotal' => $sub,
            'discount' => $disc,
            'shipping' => $ship,
            'total' => max(0, $sub - $disc + $ship),
        ];
    }
}

if (!function_exists('adjust_stock')) {
    function adjust_stock(int $variantId, int $delta, string $reason, string $ref = '', ?int $adminId = null): void
    {
        ProductVariant::where('id', $variantId)->increment('stock', $delta);
        $balance = (int) ProductVariant::where('id', $variantId)->value('stock');
        InventoryLog::create([
            'variant_id' => $variantId,
            'change_qty' => $delta,
            'balance_after' => $balance,
            'reason' => $reason,
            'ref' => $ref ?: null,
            'admin_id' => $adminId,
            'created_at' => now(),
        ]);
    }
}

if (!function_exists('set_order_status')) {
    function set_order_status(int $orderId, string $status, string $note = '', ?int $adminId = null): bool
    {
        $order = Order::find($orderId);
        if (!$order || $order->status === $status) {
            return false;
        }
        $restock = in_array($status, ['cancelled', 'returned'], true)
            && !in_array($order->status, ['cancelled', 'returned'], true);

        return DB::transaction(function () use ($order, $status, $note, $adminId, $restock) {
            if ($restock) {
                foreach ($order->items as $item) {
                    if ($item->variant_id) {
                        adjust_stock($item->variant_id, (int) $item->qty, 'Order ' . $status, $order->order_no, $adminId);
                    }
                }
            }
            $order->status = $status;
            if ($status === 'delivered' && $order->payment_method === 'cod') {
                $order->payment_status = 'paid';
            }
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $status,
                'note' => $note ?: null,
                'created_at' => now(),
            ]);
            return true;
        });
    }
}

if (!function_exists('assign_order')) {
    function assign_order(int $orderId, int $storeId): ?string
    {
        if ($storeId > 0) {
            $exists = User::where('id', $storeId)
                ->where('role', 'store_manager')
                ->where('is_active', true)
                ->exists();
            if (!$exists) {
                return 'That store manager is not available.';
            }
        }
        Order::where('id', $orderId)->update(['store_id' => $storeId > 0 ? $storeId : null]);
        return null;
    }
}

if (!function_exists('new_order_no')) {
    function new_order_no(): string
    {
        return 'AP' . date('ymd') . strtoupper(Str::random(5));
    }
}

if (!function_exists('save_upload')) {
    function save_upload(?UploadedFile $file, string $prefix = 'img'): ?string
    {
        if (!$file || !$file->isValid()) {
            return null;
        }
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $ext = 'jpg';
        }
        $dir = public_path('uploads');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $name = $prefix . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
        $file->move($dir, $name);
        return $name;
    }
}

if (!function_exists('delete_upload')) {
    function delete_upload(?string $name): void
    {
        if ($name) {
            $path = public_path('uploads/' . basename($name));
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
