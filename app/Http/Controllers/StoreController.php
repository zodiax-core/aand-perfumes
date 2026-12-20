<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    public function dashboard()
    {
        $mine = Auth::id();
        $counts = Order::where('store_id', $mine)
            ->selectRaw('status, COUNT(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status')
            ->toArray();

        $total = array_sum($counts);
        $pending = (int) ($counts['pending'] ?? 0);
        $delivered = (int) ($counts['delivered'] ?? 0);
        $deliveredToday = Order::where('store_id', $mine)
            ->where('status', 'delivered')
            ->whereDate('updated_at', today())
            ->count();

        $recent = Order::with('items')
            ->where('store_id', $mine)
            ->where('status', 'pending')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('store.dashboard', [
            'pageTitle' => 'Dashboard',
            'total' => $total,
            'pending' => $pending,
            'delivered' => $delivered,
            'deliveredToday' => $deliveredToday,
            'recent' => $recent,
        ]);
    }

    public function orders(Request $request)
    {
        $mine = Auth::id();
        $filter = in_array($request->query('status'), ['pending', 'delivered'], true) ? $request->query('status') : '';

        $query = Order::with('items')->where('store_id', $mine);
        if ($filter !== '') {
            $query->where('status', $filter);
        }
        $orders = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('store.orders', [
            'pageTitle' => 'Orders',
            'orders' => $orders,
            'filter' => $filter,
        ]);
    }

    public function updateOrder(Request $request)
    {
        $mine = Auth::id();
        $id = (int) $request->input('id');
        $new = (string) $request->input('status', '');
        $filter = in_array($request->query('status'), ['pending', 'delivered'], true) ? $request->query('status') : '';
        $redirect = redirect()->route('store.orders.index', $filter ? ['status' => $filter] : []);

        $order = Order::where('id', $id)->where('store_id', $mine)->first();
        if (!$order) {
            return $redirect->with('error', 'This order is not assigned to you.');
        }
        if (!in_array($new, ['pending', 'delivered'], true)) {
            return $redirect->with('error', 'You can only set Pending or Delivered.');
        }
        if (in_array($order->status, ['cancelled', 'returned'], true)) {
            return $redirect->with('error', 'This order was cancelled or returned. Contact the admin.');
        }
        if ($new === $order->status) {
            return $redirect->with('success', 'No change.');
        }

        set_order_status($id, $new, '', $mine);
        return $redirect->with('success', 'Order ' . $order->order_no . ' marked as ' . ucfirst($new) . '.');
    }
}
