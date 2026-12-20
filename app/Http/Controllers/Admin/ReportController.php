<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ReportController extends Controller
{
    public function reports(Request $request)
    {
        $from = (string) $request->query('from', date('Y-m-01'));
        $to = (string) $request->query('to', date('Y-m-d'));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
            $from = date('Y-m-01');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            $to = date('Y-m-d');
        }

        $ex = (string) $request->query('export', '');
        if ($ex === 'orders') {
            $rows = Order::whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to)
                ->orderBy('id')
                ->get(['order_no', 'created_at', 'name', 'email', 'phone', 'city', 'payment_method', 'payment_status', 'status', 'subtotal', 'discount', 'shipping', 'total'])
                ->map(fn ($r) => [$r->order_no, $r->created_at?->format('Y-m-d H:i:s'), $r->name, $r->email, $r->phone, $r->city, $r->payment_method, $r->payment_status, $r->status, $r->subtotal, $r->discount, $r->shipping, $r->total])
                ->all();
            return $this->csvOut('orders', ['Order', 'Date', 'Name', 'Email', 'Phone', 'City', 'Payment', 'Paid', 'Status', 'Subtotal', 'Discount', 'Shipping', 'Total'], $rows);
        }
        if ($ex === 'customers') {
            $rows = User::where('role', 'customer')->get(['name', 'email', 'phone', 'created_at'])
                ->map(fn ($r) => [$r->name, $r->email, $r->phone, $r->created_at?->format('Y-m-d H:i:s')])->all();
            return $this->csvOut('customers', ['Name', 'Email', 'Phone', 'Joined'], $rows);
        }
        if ($ex === 'subscribers') {
            $rows = Newsletter::get(['email', 'created_at'])
                ->map(fn ($r) => [$r->email, $r->created_at?->format('Y-m-d H:i:s')])->all();
            return $this->csvOut('subscribers', ['Email', 'Subscribed'], $rows);
        }
        if ($ex === 'stock') {
            $rows = ProductVariant::join('products', 'products.id', '=', 'product_variants.product_id')
                ->orderBy('products.name')
                ->get(['products.name', 'product_variants.size_label', 'product_variants.sku', 'product_variants.stock', 'product_variants.price'])
                ->map(fn ($r) => [$r->name, $r->size_label, $r->sku, $r->stock, $r->price])->all();
            return $this->csvOut('stock', ['Product', 'Size', 'SKU', 'Stock', 'Price'], $rows);
        }

        $invalid = ['cancelled', 'returned'];
        $validOrders = Order::whereNotIn('status', $invalid)->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to);
        $sum = [
            'n' => (clone $validOrders)->count(),
            'rev' => (float) (clone $validOrders)->sum('total'),
            'disc' => (float) (clone $validOrders)->sum('discount'),
            'ship' => (float) (clone $validOrders)->sum('shipping'),
        ];
        $cancel = Order::whereIn('status', $invalid)->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to)->count();

        $byDay = (clone $validOrders)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as n, SUM(total) as t')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('d')
            ->get();

        $byProd = OrderItem::select('order_items.name', 'order_items.size_label', DB::raw('SUM(order_items.qty) as q'), DB::raw('SUM(order_items.line_total) as rev'))
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotIn('orders.status', $invalid)
            ->whereDate('orders.created_at', '>=', $from)
            ->whereDate('orders.created_at', '<=', $to)
            ->groupBy('order_items.name', 'order_items.size_label')
            ->orderByDesc('rev')
            ->limit(20)
            ->get();

        $byCat = OrderItem::selectRaw("COALESCE(categories.name, 'Uncategorised') as cname, SUM(order_items.qty) as q, SUM(order_items.line_total) as rev")
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->whereNotIn('orders.status', $invalid)
            ->whereDate('orders.created_at', '>=', $from)
            ->whereDate('orders.created_at', '<=', $to)
            ->groupBy('cname')
            ->orderByDesc('rev')
            ->get();

        $byCity = (clone $validOrders)
            ->selectRaw('city, COUNT(*) as n, SUM(total) as t')
            ->groupBy('city')
            ->orderByDesc('t')
            ->limit(10)
            ->get();

        return view('admin.reports', [
            'pageTitle' => 'Reports',
            'from' => $from,
            'to' => $to,
            'sum' => $sum,
            'cancel' => $cancel,
            'byDay' => $byDay,
            'byProd' => $byProd,
            'byCat' => $byCat,
            'byCity' => $byCity,
        ]);
    }

    private function csvOut(string $name, array $header, array $rows)
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $header);
            foreach ($rows as $r) {
                fputcsv($out, $r);
            }
            fclose($out);
        }, $name . '-' . date('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=utf-8']);
    }

    public function settings()
    {
        $S = Setting::pluck('v', 'k')->toArray();
        return view('admin.settings', [
            'pageTitle' => 'Settings',
            'S' => $S,
        ]);
    }

    public function saveSettings(Request $request)
    {
        $keys = ['site_tagline', 'announcement', 'contact_email', 'contact_phone', 'whatsapp', 'address', 'shipping_fee', 'free_shipping_min', 'bank_details', 'instagram', 'facebook'];
        foreach ($keys as $k) {
            Setting::updateOrCreate(['k' => $k], ['v' => trim((string) $request->input($k, ''))]);
        }
        return redirect()->route('admin.settings.index')->with('success', 'Settings saved.');
    }

    public function updatePassword(Request $request)
    {
        $admin = Auth::user();
        if (!Hash::check((string) $request->input('current', ''), $admin->password)) {
            return redirect()->route('admin.settings.index')->with('error', 'Current password is incorrect.');
        }
        $request->validate([
            'new' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $admin->update(['password' => Hash::make($request->input('new'))]);
        return redirect()->route('admin.settings.index')->with('success', 'Admin password changed.');
    }
}
