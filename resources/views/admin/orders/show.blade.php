@extends('layouts.admin')

@section('content')
<p class="no-print"><a href="{{ route('admin.orders.index') }}">&larr; All orders</a></p>
<div class="order-cols">
  <div>
    <div class="form-card">
      <h3>Order {{ $order->order_no }} {!! status_badge($order->status) !!}</h3>
      <p class="muted">Placed {{ $order->created_at?->format('d M Y, h:i A') }}</p>
      <div class="table-wrap"><table class="table">
        <tr><th>Item</th><th>Size</th><th>Price</th><th>Qty</th><th>Total</th></tr>
        @foreach ($order->items as $i)
          <tr><td>{{ $i->name }}</td><td>{{ $i->size_label }}</td><td>{{ money($i->price) }}</td><td>{{ $i->qty }}</td><td>{{ money($i->line_total) }}</td></tr>
        @endforeach
      </table></div>
      <div class="sum-row"><span>Subtotal</span><span>{{ money($order->subtotal) }}</span></div>
      @if ($order->discount > 0)<div class="sum-row"><span>Discount {{ $order->coupon_code }}</span><span>- {{ money($order->discount) }}</span></div>@endif
      <div class="sum-row"><span>Shipping</span><span>{{ money($order->shipping) }}</span></div>
      <div class="sum-row total"><span>Total</span><span>{{ money($order->total) }}</span></div>
    </div>
    <div class="form-card">
      <h3>Tracking timeline</h3>
      @include('partials.tracking', ['order' => $order, 'history' => $order->statusHistory])
    </div>
  </div>
  <div>
    <div class="form-card form">
      <h3>Update order</h3>
      <form method="post" action="{{ route('admin.orders.status', $order->id) }}">
        @csrf
        <label>Status
          <select name="status">
            @foreach (order_statuses() as $k => $l)
              <option value="{{ $k }}" {{ $order->status === $k ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
          </select>
        </label>
        <label>Courier<input name="courier" value="{{ $order->courier }}" placeholder="e.g. TCS, Leopards, Trax"></label>
        <label>Tracking number<input name="tracking_no" value="{{ $order->tracking_no }}"></label>
        <label>Note shown to customer<textarea name="note" rows="2" placeholder="Optional"></textarea></label>
        <button class="btn btn-gold btn-block">Save &amp; update</button>
        <p class="muted">Cancelling or returning an order automatically restores its stock.</p>
      </form>
    </div>
    <div class="form-card form">
      <h3>Assigned store</h3>
      <form method="post" action="{{ route('admin.orders.assign-one', $order->id) }}">
        @csrf
        <select name="store_id">
          <option value="0">Unassigned</option>
          @foreach ($stores as $sm)
            <option value="{{ $sm->id }}" {{ (int)$order->store_id === (int)$sm->id ? 'selected' : '' }}>{{ $sm->name }}</option>
          @endforeach
        </select>
        <button class="btn btn-sm" style="margin-top:8px">Assign</button>
        @if ($stores->isEmpty())<p class="muted">No store managers yet. Add one under Store Managers.</p>@endif
      </form>
    </div>
    <div class="form-card form">
      <h3>Payment</h3>
      <p>{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Bank transfer' }}</p>
      <form method="post" action="{{ route('admin.orders.payment', $order->id) }}">
        @csrf
        <select name="payment_status">
          @foreach (['unpaid', 'paid', 'refunded'] as $s)
            <option {{ $order->payment_status === $s ? 'selected' : '' }}>{{ $s }}</option>
          @endforeach
        </select>
        <button class="btn btn-sm" style="margin-top:8px">Update payment</button>
      </form>
    </div>
    <div class="form-card">
      <h3>Customer</h3>
      <p><strong>{{ $order->name }}</strong><br>{{ $order->email }}<br>{{ $order->phone }}</p>
      <p class="pre-wrap">{{ $order->address }}, {{ $order->city }} {{ $order->province }} {{ $order->postal_code }}</p>
      @if ($order->notes)<p><strong>Customer note:</strong> {{ $order->notes }}</p>@endif
      @if ($order->user_id)<a href="{{ route('admin.customers.show', $order->user_id) }}">View customer account</a>@else<span class="muted">Guest checkout</span>@endif
      <p class="no-print"><a class="btn btn-sm btn-ghost" target="_blank" href="{{ route('admin.orders.invoice', $order->id) }}">Print invoice</a></p>
    </div>
  </div>
</div>
@endsection
