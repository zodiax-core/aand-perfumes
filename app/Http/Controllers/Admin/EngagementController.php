<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Newsletter;
use App\Models\Order;
use App\Models\Page;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EngagementController extends Controller
{
    /* -------- Customers -------- */
    public function customers(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $query = User::where('role', 'customer')
            ->withCount('orders as orders_count')
            ->withSum(['orders as spent' => fn ($sub) => $sub->whereNotIn('status', ['cancelled', 'returned'])], 'total');

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(fn ($sub) => $sub->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('phone', 'like', $like));
        }

        $customers = $query->orderByDesc('id')->paginate(20)->withQueryString();
        return view('admin.customers.index', [
            'pageTitle' => 'Customers',
            'customers' => $customers,
            'q' => $q,
        ]);
    }

    public function toggleCustomer(Request $request)
    {
        $u = User::where('role', 'customer')->findOrFail((int) $request->input('id'));
        $u->update(['is_active' => !$u->is_active]);
        return redirect()->route('admin.customers.index')->with('success', 'Customer status updated.');
    }

    public function showCustomer(int $id)
    {
        $customer = User::where('role', 'customer')->find($id);
        if (!$customer) {
            return redirect()->route('admin.customers.index')->with('error', 'Customer not found.');
        }
        $orders = $customer->orders()->get();
        $addrs = $customer->addresses()->get();
        $spent = $orders->whereNotIn('status', ['cancelled', 'returned'])->sum('total');

        return view('admin.customers.show', [
            'pageTitle' => 'Customer',
            'customer' => $customer,
            'orders' => $orders,
            'addrs' => $addrs,
            'spent' => $spent,
        ]);
    }

    /* -------- Reviews -------- */
    public function reviews()
    {
        $reviews = Review::with(['product', 'user'])
            ->orderBy('is_approved')
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        return view('admin.reviews', [
            'pageTitle' => 'Reviews',
            'reviews' => $reviews,
        ]);
    }

    public function approveReview(Request $request)
    {
        $r = Review::findOrFail((int) $request->input('id'));
        $r->update(['is_approved' => !$r->is_approved]);
        return redirect()->route('admin.reviews.index')->with('success', 'Review updated.');
    }

    public function deleteReview(Request $request)
    {
        Review::where('id', (int) $request->input('id'))->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted.');
    }

    /* -------- Messages -------- */
    public function messages()
    {
        $messages = ContactMessage::orderBy('is_read')->orderByDesc('id')->limit(100)->get();
        $subs = Newsletter::count();

        return view('admin.messages', [
            'pageTitle' => 'Messages',
            'messages' => $messages,
            'subs' => $subs,
        ]);
    }

    public function toggleMessageRead(Request $request)
    {
        $m = ContactMessage::findOrFail((int) $request->input('id'));
        $m->update(['is_read' => !$m->is_read]);
        return redirect()->route('admin.messages.index');
    }

    public function deleteMessage(Request $request)
    {
        ContactMessage::where('id', (int) $request->input('id'))->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted.');
    }

    /* -------- Static Pages -------- */
    public function pages(Request $request)
    {
        $pages = Page::orderBy('id')->get(['id', 'slug', 'title']);
        $edit = $request->filled('edit') ? Page::find((int) $request->query('edit')) : null;
        return view('admin.pages', [
            'pageTitle' => 'Static pages',
            'pages' => $pages,
            'edit' => $edit,
        ]);
    }

    public function savePage(Request $request)
    {
        $id = (int) $request->input('id', 0);
        $title = trim((string) $request->input('title', ''));
        if ($title === '') {
            return redirect()->route('admin.pages.index', ['edit' => $id])->with('error', 'Title is required.');
        }
        Page::where('id', $id)->update([
            'title' => $title,
            'content' => (string) $request->input('content', ''),
        ]);
        return redirect()->route('admin.pages.index', ['edit' => $id])->with('success', 'Page saved.');
    }

    /* -------- Store Managers -------- */
    public function storeManagers()
    {
        $managers = User::where('role', 'store_manager')
            ->withCount([
                'assignedOrders as total_orders',
                'assignedOrders as pending_orders' => fn ($q) => $q->where('status', 'pending'),
            ])
            ->orderByDesc('id')
            ->get();

        return view('admin.store-managers', [
            'pageTitle' => 'Store Managers',
            'managers' => $managers,
        ]);
    }

    public function addStoreManager(Request $request)
    {
        $name = trim((string) $request->input('name', ''));
        $email = strtolower(trim((string) $request->input('email', '')));
        $phone = trim((string) $request->input('phone', ''));
        $pass = (string) $request->input('password', '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->route('admin.store-managers.index')->with('error', 'Enter a name and a valid email.');
        }
        if (strlen($pass) < 8) {
            return redirect()->route('admin.store-managers.index')->with('error', 'Password must be at least 8 characters.');
        }

        try {
            User::create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone ?: null,
                'password' => Hash::make($pass),
                'role' => 'store_manager',
                'is_active' => true,
            ]);
            return redirect()->route('admin.store-managers.index')->with('success', 'Store manager added. They can log in with that email and password.');
        } catch (QueryException $e) {
            return redirect()->route('admin.store-managers.index')->with('error', 'That email is already used by another account.');
        }
    }

    public function toggleStoreManager(Request $request)
    {
        $u = User::where('role', 'store_manager')->findOrFail((int) $request->input('id'));
        $u->update(['is_active' => !$u->is_active]);
        return redirect()->route('admin.store-managers.index')->with('success', 'Store manager updated.');
    }

    public function resetStoreManagerPassword(Request $request)
    {
        $pass = (string) $request->input('password', '');
        if (strlen($pass) < 8) {
            return redirect()->route('admin.store-managers.index')->with('error', 'Password must be at least 8 characters.');
        }
        User::where('role', 'store_manager')->where('id', (int) $request->input('id'))
            ->update(['password' => Hash::make($pass)]);
        return redirect()->route('admin.store-managers.index')->with('success', 'Password changed.');
    }

    public function deleteStoreManager(Request $request)
    {
        User::where('role', 'store_manager')->where('id', (int) $request->input('id'))->delete();
        return redirect()->route('admin.store-managers.index')->with('success', 'Store manager deleted. Their orders are now unassigned.');
    }
}
