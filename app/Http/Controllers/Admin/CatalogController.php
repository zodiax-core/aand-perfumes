<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\InventoryLog;
use App\Models\ProductVariant;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    /* -------- Categories -------- */
    public function categories(Request $request)
    {
        $cats = Category::withCount('products as n')->orderBy('sort_order')->orderBy('name')->get();
        $edit = $request->filled('edit') ? $cats->firstWhere('id', (int) $request->query('edit')) : null;
        return view('admin.categories', [
            'pageTitle' => 'Categories',
            'cats' => $cats,
            'edit' => $edit,
        ]);
    }

    public function saveCategory(Request $request)
    {
        $id = (int) $request->input('id', 0);
        $name = trim((string) $request->input('name', ''));
        if ($name === '') {
            return redirect()->route('admin.categories.index')->with('error', 'Name is required.');
        }
        $data = [
            'name' => $name,
            'description' => trim((string) $request->input('description', '')) ?: null,
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
        ];

        try {
            if ($id) {
                Category::where('id', $id)->update($data);
            } else {
                $base = Str::slug($name) ?: 'item';
                $slug = $base;
                $n = 1;
                while (Category::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . (++$n);
                }
                Category::create(array_merge($data, ['slug' => $slug]));
            }
            return redirect()->route('admin.categories.index')->with('success', 'Category saved.');
        } catch (QueryException $e) {
            return redirect()->route('admin.categories.index')->with('error', 'Could not save category.');
        }
    }

    public function deleteCategory(Request $request)
    {
        Category::where('id', (int) $request->input('id'))->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted. Its products are now uncategorised.');
    }

    /* -------- Inventory -------- */
    public function inventory(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $filter = (string) $request->query('filter', '');

        $query = ProductVariant::with('product')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->select('product_variants.*', 'products.name as product_name');

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(fn ($sub) => $sub->where('products.name', 'like', $like)->orWhere('product_variants.sku', 'like', $like));
        }
        if ($filter === 'low') {
            $query->whereColumn('product_variants.stock', '<=', 'product_variants.low_stock_threshold')
                ->where('product_variants.stock', '>', 0);
        } elseif ($filter === 'out') {
            $query->where('product_variants.stock', '<=', 0);
        }

        $variants = $query->orderBy('product_variants.stock')->orderBy('products.name')->get();
        $val = (float) ProductVariant::selectRaw('COALESCE(SUM(stock * price), 0)')->value('COALESCE(SUM(stock * price), 0)');
        $units = (int) ProductVariant::sum('stock');

        $recent = InventoryLog::with(['variant.product', 'admin'])
            ->orderByDesc('id')
            ->limit(12)
            ->get();

        return view('admin.inventory', [
            'pageTitle' => 'Inventory',
            'variants' => $variants,
            'val' => $val,
            'units' => $units,
            'recent' => $recent,
            'q' => $q,
            'filter' => $filter,
        ]);
    }

    public function adjustInventory(Request $request)
    {
        $vid = (int) $request->input('variant_id', 0);
        $qty = (int) $request->input('qty', 0);
        $type = (string) $request->input('type', 'add');
        $reason = trim((string) $request->input('reason', '')) ?: ($type === 'add' ? 'Restock' : ($type === 'remove' ? 'Stock removed' : 'Stock count correction'));

        $backParams = array_filter($request->only(['q', 'filter']));
        $redirect = redirect()->route('admin.inventory.index', $backParams);

        $variant = ProductVariant::find($vid);
        if (!$variant) {
            return $redirect->with('error', 'Variant not found.');
        }

        if ($type === 'set') {
            $d = max(0, $qty) - (int) $variant->stock;
            if ($d !== 0) {
                adjust_stock($vid, $d, $reason, '', Auth::id());
            }
            return $redirect->with('success', 'Stock set to ' . max(0, $qty) . '.');
        }
        if ($qty <= 0) {
            return $redirect->with('error', 'Enter a quantity greater than zero.');
        }
        if ($type === 'remove' && $qty > $variant->stock) {
            return $redirect->with('error', 'Cannot remove more than the current stock (' . $variant->stock . ').');
        }

        adjust_stock($vid, $type === 'remove' ? -$qty : $qty, $reason, '', Auth::id());
        return $redirect->with('success', 'Stock updated.');
    }

    public function inventoryLog()
    {
        $logs = InventoryLog::with(['variant.product', 'admin'])
            ->orderByDesc('id')
            ->paginate(30);

        return view('admin.inventory-log', [
            'pageTitle' => 'Inventory log',
            'logs' => $logs,
        ]);
    }

    /* -------- Coupons -------- */
    public function coupons(Request $request)
    {
        $coupons = Coupon::orderByDesc('id')->get();
        $edit = $request->filled('edit') ? $coupons->firstWhere('id', (int) $request->query('edit')) : null;
        return view('admin.coupons', [
            'pageTitle' => 'Coupons',
            'coupons' => $coupons,
            'edit' => $edit,
        ]);
    }

    public function saveCoupon(Request $request)
    {
        $id = (int) $request->input('id', 0);
        $code = strtoupper(preg_replace('/[^A-Za-z0-9_-]/', '', (string) $request->input('code', '')));
        $type = $request->input('type') === 'fixed' ? 'fixed' : 'percent';
        $val = max(0, (float) $request->input('value', 0));
        if ($type === 'percent') {
            $val = min(100, $val);
        }

        if ($code === '' || $val <= 0) {
            return redirect()->route('admin.coupons.index')->with('error', 'Enter a code and a value above zero.');
        }

        $data = [
            'code' => $code,
            'type' => $type,
            'value' => $val,
            'min_order' => max(0, (float) $request->input('min_order', 0)),
            'max_uses' => max(0, (int) $request->input('max_uses', 0)),
            'expires_at' => $request->input('expires_at') ?: null,
            'is_active' => $request->boolean('is_active'),
        ];

        try {
            if ($id) {
                Coupon::where('id', $id)->update($data);
            } else {
                Coupon::create($data);
            }
            return redirect()->route('admin.coupons.index')->with('success', 'Coupon saved.');
        } catch (QueryException $e) {
            return redirect()->route('admin.coupons.index')->with('error', 'That coupon code already exists.');
        }
    }

    public function deleteCoupon(Request $request)
    {
        Coupon::where('id', (int) $request->input('id'))->delete();
        return redirect()->route('admin.coupons.index')->with('success', 'Coupon deleted.');
    }

    /* -------- Banners -------- */
    public function banners(Request $request)
    {
        $banners = Banner::orderBy('sort_order')->orderBy('id')->get();
        $edit = $request->filled('edit') ? $banners->firstWhere('id', (int) $request->query('edit')) : null;
        return view('admin.banners', [
            'pageTitle' => 'Home banners',
            'banners' => $banners,
            'edit' => $edit,
        ]);
    }

    public function saveBanner(Request $request)
    {
        $id = (int) $request->input('id', 0);
        $title = trim((string) $request->input('title', ''));
        if ($title === '') {
            return redirect()->route('admin.banners.index')->with('error', 'Title is required.');
        }
        if ($request->hasFile('image')) {
            $request->validate(['image' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:4096']]);
        }

        $bg = (string) $request->input('bg_color', '');
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $bg)) {
            $bg = '#1f2d27';
        }

        $newImg = $request->hasFile('image') ? save_upload($request->file('image'), 'b') : null;
        $data = [
            'title' => $title,
            'subtitle' => trim((string) $request->input('subtitle', '')) ?: null,
            'button_text' => trim((string) $request->input('button_text', '')) ?: null,
            'link' => trim((string) $request->input('link', '')) ?: null,
            'bg_color' => $bg,
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($id) {
            $banner = Banner::findOrFail($id);
            if ($newImg) {
                delete_upload($banner->image);
                $data['image'] = $newImg;
            } elseif ($request->boolean('remove_image')) {
                delete_upload($banner->image);
                $data['image'] = null;
            }
            $banner->update($data);
        } else {
            $data['image'] = $newImg;
            Banner::create($data);
        }

        return redirect()->route('admin.banners.index')->with('success', 'Banner saved.');
    }

    public function deleteBanner(Request $request)
    {
        $b = Banner::find((int) $request->input('id'));
        if ($b) {
            delete_upload($b->image);
            $b->delete();
        }
        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted.');
    }
}
