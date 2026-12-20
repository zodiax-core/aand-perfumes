<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $invalid = ['cancelled', 'returned'];

        $today = (float) Order::whereDate('created_at', today())->whereNotIn('status', $invalid)->sum('total');
        $month = (float) Order::whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->whereNotIn('status', $invalid)->sum('total');
        $ordersToday = Order::whereDate('created_at', today())->count();
        $pending = Order::whereIn('status', ['pending', 'confirmed', 'processing'])->count();
        $customers = User::where('role', 'customer')->count();

        $lowQuery = ProductVariant::with('product')
            ->whereColumn('stock', '<=', 'low_stock_threshold')
            ->whereHas('product', fn ($q) => $q->where('is_active', true));
        $lowCount = (clone $lowQuery)->count();
        $low = $lowQuery->orderBy('stock')->limit(8)->get();

        $recent = Order::orderByDesc('id')->limit(8)->get();

        $top = OrderItem::select('order_items.name', DB::raw('SUM(order_items.qty) as q'), DB::raw('SUM(order_items.line_total) as rev'))
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotIn('orders.status', $invalid)
            ->groupBy('order_items.name')
            ->orderByDesc('q')
            ->limit(5)
            ->get();

        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $days[now()->subDays($i)->format('Y-m-d')] = 0.0;
        }
        $rows = Order::selectRaw('DATE(created_at) as d, SUM(total) as t')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->whereNotIn('status', $invalid)
            ->groupByRaw('DATE(created_at)')
            ->get();
        foreach ($rows as $r) {
            if (isset($days[$r->d])) {
                $days[$r->d] = (float) $r->t;
            }
        }
        $maxDay = max(1, max($days));

        return view('admin.dashboard', [
            'pageTitle' => 'Dashboard',
            'today' => $today,
            'month' => $month,
            'ordersToday' => $ordersToday,
            'pending' => $pending,
            'customers' => $customers,
            'lowCount' => $lowCount,
            'low' => $low,
            'recent' => $recent,
            'top' => $top,
            'days' => $days,
            'maxDay' => $maxDay,
        ]);
    }
}
