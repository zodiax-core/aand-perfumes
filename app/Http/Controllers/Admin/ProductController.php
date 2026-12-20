<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $cat = (int) $request->query('cat', 0);

        $query = Product::withPriceStats();
        if ($q !== '') {
            $query->where('products.name', 'like', '%' . $q . '%');
        }
        if ($cat) {
            $query->where('products.category_id', $cat);
        }

        $products = $query->orderByDesc('products.id')->paginate(15)->withQueryString();
        $cats = Category::orderBy('name')->get(['id', 'name']);
        $catName = $cats->pluck('name', 'id')->toArray();

        return view('admin.products.index', [
            'pageTitle' => 'Products',
            'products' => $products,
            'cats' => $cats,
            'catName' => $catName,
            'q' => $q,
            'cat' => $cat,
        ]);
    }

    public function toggle(Request $request)
    {
        $p = Product::findOrFail((int) $request->input('id'));
        $p->update(['is_active' => !$p->is_active]);
        return redirect()->route('admin.products.index')->with('success', 'Product visibility updated.');
    }

    public function destroy(Request $request)
    {
        $p = Product::findOrFail((int) $request->input('id'));
        delete_upload($p->image);
        $p->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    public function edit(Request $request)
    {
        $id = (int) $request->query('id', 0);
        $product = null;
        $variants = collect();
        if ($id) {
            $product = Product::with('variants')->find($id);
            if (!$product) {
                return redirect()->route('admin.products.index')->with('error', 'Product not found.');
            }
            $variants = $product->variants;
        }
        $cats = Category::orderBy('name')->get(['id', 'name']);

        return view('admin.products.edit', [
            'pageTitle' => $id ? 'Edit product' : 'Add product',
            'product' => $product,
            'variants' => $variants,
            'cats' => $cats,
            'id' => $id,
        ]);
    }

    public function save(Request $request)
    {
        $id = (int) $request->input('id', 0);
        $product = $id ? Product::with('variants')->findOrFail($id) : null;

        $name = trim((string) $request->input('name', ''));
        $rows = array_filter((array) $request->input('variants', []), fn ($r) => trim((string) ($r['size_label'] ?? '')) !== '');

        if ($name === '') {
            return back()->withInput()->with('error', 'Product name is required.');
        }
        if ($request->hasFile('image')) {
            $request->validate([
                'image' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
            ]);
        }
        if (!$rows) {
            return back()->withInput()->with('error', 'Add at least one size with a price.');
        }

        $color = (string) $request->input('color', '');
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            $color = '#b08d57';
        }
        $gender = in_array($request->input('gender'), ['men', 'women', 'unisex'], true) ? $request->input('gender') : 'unisex';
        $catId = (int) $request->input('category_id', 0) ?: null;

        $newImg = $request->hasFile('image') ? save_upload($request->file('image'), 'p') : null;
        $dropOld = null;

        try {
            $savedId = DB::transaction(function () use ($request, $product, $id, $name, $gender, $catId, $color, $rows, $newImg, &$dropOld) {
                if ($product) {
                    if ($newImg) {
                        $dropOld = $product->image;
                        $img = $newImg;
                    } elseif ($request->boolean('remove_image')) {
                        $dropOld = $product->image;
                        $img = null;
                    } else {
                        $img = $product->image;
                    }

                    $product->update([
                        'category_id' => $catId,
                        'name' => $name,
                        'gender' => $gender,
                        'short_desc' => trim((string) $request->input('short_desc', '')),
                        'description' => trim((string) $request->input('description', '')),
                        'notes_top' => trim((string) $request->input('notes_top', '')),
                        'notes_heart' => trim((string) $request->input('notes_heart', '')),
                        'notes_base' => trim((string) $request->input('notes_base', '')),
                        'image' => $img,
                        'color' => $color,
                        'is_featured' => $request->boolean('is_featured'),
                        'is_new' => $request->boolean('is_new'),
                        'is_active' => $request->boolean('is_active'),
                    ]);
                    $pid = $product->id;
                    $existing = $product->variants->keyBy('id');
                } else {
                    $base = Str::slug($name) ?: 'item';
                    $slug = $base;
                    $n = 1;
                    while (Product::where('slug', $slug)->exists()) {
                        $slug = $base . '-' . (++$n);
                    }
                    $created = Product::create([
                        'category_id' => $catId,
                        'name' => $name,
                        'slug' => $slug,
                        'gender' => $gender,
                        'short_desc' => trim((string) $request->input('short_desc', '')),
                        'description' => trim((string) $request->input('description', '')),
                        'notes_top' => trim((string) $request->input('notes_top', '')),
                        'notes_heart' => trim((string) $request->input('notes_heart', '')),
                        'notes_base' => trim((string) $request->input('notes_base', '')),
                        'image' => $newImg,
                        'color' => $color,
                        'is_featured' => $request->boolean('is_featured'),
                        'is_new' => $request->boolean('is_new'),
                        'is_active' => $request->boolean('is_active'),
                    ]);
                    $pid = $created->id;
                    $existing = collect();
                }

                $keep = [];
                $adminId = Auth::id();
                foreach ($rows as $r) {
                    $vid = (int) ($r['id'] ?? 0);
                    $size = trim((string) $r['size_label']);
                    $price = max(0, (float) ($r['price'] ?? 0));
                    $sale = ($r['sale_price'] ?? '') !== '' ? max(0, (float) $r['sale_price']) : null;
                    $stock = max(0, (int) ($r['stock'] ?? 0));
                    $thr = max(0, (int) ($r['low_stock_threshold'] ?? 5));
                    $sku = trim((string) ($r['sku'] ?? ''));
                    if ($sku === '') {
                        $sku = strtoupper(substr(Str::slug($name) ?: 'ITEM', 0, 6)) . '-' . strtoupper(Str::slug($size) ?: 'SZ') . '-' . $pid;
                    }

                    if ($vid && $existing->has($vid)) {
                        $ev = $existing->get($vid);
                        $ev->update([
                            'size_label' => $size,
                            'price' => $price,
                            'sale_price' => $sale,
                            'low_stock_threshold' => $thr,
                            'sku' => $sku,
                        ]);
                        $diff = $stock - (int) $ev->stock;
                        if ($diff !== 0) {
                            adjust_stock($vid, $diff, 'Manual edit (product form)', '', $adminId);
                        }
                        $keep[] = $vid;
                    } else {
                        $nv = ProductVariant::create([
                            'product_id' => $pid,
                            'size_label' => $size,
                            'price' => $price,
                            'sale_price' => $sale,
                            'stock' => 0,
                            'low_stock_threshold' => $thr,
                            'sku' => $sku,
                        ]);
                        if ($stock > 0) {
                            adjust_stock($nv->id, $stock, 'Opening stock', '', $adminId);
                        }
                        $keep[] = $nv->id;
                    }
                }

                foreach ($existing->keys() as $evId) {
                    if (!in_array($evId, $keep, true)) {
                        ProductVariant::where('id', $evId)->delete();
                    }
                }

                return $pid;
            });
        } catch (QueryException $e) {
            if ($newImg) {
                delete_upload($newImg);
            }
            $msg = str_contains($e->getMessage(), 'Duplicate') ? 'A SKU you entered is already in use.' : 'Could not save product: ' . $e->getMessage();
            return back()->withInput()->with('error', $msg);
        }

        if ($dropOld) {
            delete_upload($dropOld);
        }

        return redirect()->route('admin.products.edit', ['id' => $savedId])->with('success', 'Product saved.');
    }
}
