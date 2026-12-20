<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalOrders = Order::where('user_id', $user->id)->count();
        $spent = (float) Order::where('user_id', $user->id)
            ->whereNotIn('status', ['cancelled', 'returned'])
            ->sum('total');
        $activeOrders = Order::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed', 'processing', 'shipped', 'out_for_delivery'])
            ->count();
        $wishlistCount = Wishlist::where('user_id', $user->id)->count();
        $recent = Order::where('user_id', $user->id)->orderByDesc('id')->limit(5)->get();

        return view('account.index', [
            'pageTitle' => 'My account',
            'user' => $user,
            'totalOrders' => $totalOrders,
            'spent' => $spent,
            'activeOrders' => $activeOrders,
            'wishlistCount' => $wishlistCount,
            'recent' => $recent,
        ]);
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->withSum('items as items_qty', 'qty')
            ->orderByDesc('id')
            ->get();

        return view('account.orders', [
            'pageTitle' => 'My orders',
            'orders' => $orders,
        ]);
    }

    public function showOrder(string $orderNo)
    {
        $order = Order::with(['items', 'statusHistory'])
            ->where('order_no', $orderNo)
            ->where('user_id', Auth::id())
            ->first();

        return view('account.order', [
            'pageTitle' => 'Order details',
            'order' => $order,
        ]);
    }

    public function cancelOrder(string $orderNo)
    {
        $order = Order::where('order_no', $orderNo)->where('user_id', Auth::id())->firstOrFail();
        if ($order->status === 'pending' && set_order_status($order->id, 'cancelled', 'Cancelled by customer.')) {
            return redirect()->route('account.order.show', $orderNo)->with('success', 'Your order has been cancelled.');
        }
        return redirect()->route('account.order.show', $orderNo)->with('error', 'This order can no longer be cancelled. Please contact us.');
    }

    public function addresses(Request $request)
    {
        $user = Auth::user();
        $addrs = $user->addresses()->get();
        $edit = null;
        if ($request->filled('edit')) {
            $edit = $addrs->firstWhere('id', (int) $request->query('edit'));
        }

        return view('account.addresses', [
            'pageTitle' => 'My addresses',
            'user' => $user,
            'addrs' => $addrs,
            'edit' => $edit,
        ]);
    }

    public function saveAddress(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'id' => ['nullable', 'integer'],
            'label' => ['nullable', 'string', 'max:40'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:80'],
            'province' => ['nullable', 'string', 'max:80'],
            'postal_code' => ['nullable', 'string', 'max:20'],
        ]);

        $data = [
            'label' => trim((string) ($validated['label'] ?? '')) ?: 'Home',
            'name' => trim($validated['name']),
            'phone' => trim($validated['phone']),
            'address' => trim($validated['address']),
            'city' => trim($validated['city']),
            'province' => trim((string) ($validated['province'] ?? '')) ?: null,
            'postal_code' => trim((string) ($validated['postal_code'] ?? '')) ?: null,
        ];

        $id = (int) ($validated['id'] ?? 0);
        if ($id) {
            Address::where('id', $id)->where('user_id', $user->id)->update($data);
        } else {
            $user->addresses()->create($data);
        }

        return redirect()->route('account.addresses')->with('success', 'Address saved.');
    }

    public function deleteAddress(Request $request)
    {
        Address::where('id', (int) $request->input('id'))->where('user_id', Auth::id())->delete();
        return redirect()->route('account.addresses')->with('success', 'Address removed.');
    }

    public function defaultAddress(Request $request)
    {
        $uid = Auth::id();
        Address::where('user_id', $uid)->update(['is_default' => false]);
        Address::where('id', (int) $request->input('id'))->where('user_id', $uid)->update(['is_default' => true]);
        return redirect()->route('account.addresses')->with('success', 'Default address updated.');
    }

    public function profile()
    {
        return view('account.profile', [
            'pageTitle' => 'Profile',
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user->update([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim((string) ($validated['phone'] ?? '')) ?: null,
        ]);

        return redirect()->route('account.profile')->with('success', 'Profile updated.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        if (!Hash::check((string) $request->input('current', ''), $user->password)) {
            return redirect()->route('account.profile')->with('error', 'Current password is incorrect.');
        }

        $request->validate([
            'new' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update(['password' => Hash::make($request->input('new'))]);
        return redirect()->route('account.profile')->with('success', 'Password changed.');
    }
}
