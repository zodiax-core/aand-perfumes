<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', '');
        $q = trim((string) $request->query('q', ''));
        $from = (string) $request->query('from', '');
        $to = (string) $request->query('to', '');

        $query = Order::query();
        if (array_key_exists($status, order_statuses())) {
            $query->where('status', $status);
        }
        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('order_no', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like);
            });
        }
        if ($from !== '') {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to !== '') {
            $query->whereDate('created_at', '<=', $to);
        }

        $orders = $query->orderByDesc('id')->paginate(20)->withQueryString();
        $counts = Order::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status')->toArray();
        $stores = User::where('role', 'store_manager')->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('admin.orders.index', [
            'pageTitle' => 'Orders',
            'orders' => $orders,
            'counts' => $counts,
            'stores' => $stores,
            'status' => $status,
            'q' => $q,
            'from' => $from,
            'to' => $to,
        ]);
    }

    public function assign(Request $request)
    {
        $err = assign_order((int) $request->input('id'), (int) $request->input('store_id'));
        $back = trim((string) $request->input('back', ''));
        $url = route('admin.orders.index') . ($back ? '?' . ltrim($back, '?') : '');
        return redirect($url)->with($err ? 'error' : 'success', $err ?: 'Store assignment saved.');
    }

    public function show(int $id)
    {
        $order = Order::with(['items', 'statusHistory'])->find($id);
        if (!$order) {
            return redirect()->route('admin.orders.index')->with('error', 'Order not found.');
        }
        $stores = User::where('role', 'store_manager')->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('admin.orders.show', [
            'pageTitle' => 'Order details',
            'order' => $order,
            'stores' => $stores,
        ]);
    }

    public function updateStatus(Request $request, int $id)
    {
        $order = Order::findOrFail($id);
        $new = (string) $request->input('status', '');
        $courier = trim((string) $request->input('courier', ''));
        $track = trim((string) $request->input('tracking_no', ''));
        $note = trim((string) $request->input('note', ''));

        $order->update([
            'courier' => $courier ?: null,
            'tracking_no' => $track ?: null,
        ]);

        if (array_key_exists($new, order_statuses()) && $new !== $order->status) {
            if ($new === 'shipped' && $note === '' && $track !== '') {
                $note = 'Shipped via ' . ($courier ?: 'courier') . ', tracking no ' . $track . '.';
            }
            set_order_status($id, $new, $note, Auth::id());
            return redirect()->route('admin.orders.show', $id)->with('success', 'Order marked as ' . order_statuses()[$new] . '.');
        }

        if ($note !== '') {
            OrderStatusHistory::create([
                'order_id' => $id,
                'status' => $order->status,
                'note' => $note,
                'created_at' => now(),
            ]);
        }

        return redirect()->route('admin.orders.show', $id)->with('success', 'Order details saved.');
    }

    public function assignFromOrder(Request $request, int $id)
    {
        $err = assign_order($id, (int) $request->input('store_id'));
        return redirect()->route('admin.orders.show', $id)->with($err ? 'error' : 'success', $err ?: 'Store assignment saved.');
    }

    public function updatePayment(Request $request, int $id)
    {
        $ps = in_array($request->input('payment_status'), ['unpaid', 'paid', 'refunded'], true)
            ? $request->input('payment_status')
            : 'unpaid';
        Order::where('id', $id)->update(['payment_status' => $ps]);
        return redirect()->route('admin.orders.show', $id)->with('success', 'Payment status updated.');
    }

    public function invoice(int $id)
    {
        $order = Order::with('items')->find($id);
        if (!$order) {
            abort(404, 'Order not found');
        }
        return view('admin.orders.invoice', ['order' => $order]);
    }
}
