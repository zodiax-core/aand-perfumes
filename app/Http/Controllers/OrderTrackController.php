<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackController extends Controller
{
    public function index(Request $request)
    {
        $no = trim((string) $request->query('no', ''));
        $contact = trim((string) $request->query('contact', ''));
        $order = null;
        $msg = '';

        if ($no !== '') {
            $cleanPhone = str_replace(' ', '', $contact);
            $order = Order::with('statusHistory')
                ->where('order_no', $no)
                ->where(function ($q) use ($contact, $cleanPhone) {
                    $q->whereRaw('LOWER(email) = LOWER(?)', [$contact])
                      ->orWhereRaw('REPLACE(phone, " ", "") = ?', [$cleanPhone]);
                })
                ->first();

            if (!$order) {
                $msg = 'We could not find an order matching those details. Check the order number and the email or phone used at checkout.';
            }
        }

        $pageTitle = 'Track your order';
        return view('track-order', compact('no', 'contact', 'order', 'msg', 'pageTitle'));
    }
}
