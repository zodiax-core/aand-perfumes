@extends('layouts.account')

@section('account_content')
@if (!$order)
  <div class="alert alert-error">Order not found.</div>
@else
  <h1 class="page-h" style="margin-top:0">Order {{ $order->order_no }} {!! status_badge($order->status) !!}</h1>
  <div class="box">@include('partials.tracking', ['order' => $order, 'history' => $order->statusHistory])</div>
  <div class="table-wrap"><table class="table">
    <tr><th>Item</th><th>Size</th><th>Price</th><th>Qty</th><th>Total</th></tr>
    @foreach ($order->items as $i)
      <tr><td>{{ $i->name }}</td><td>{{ $i->size_label }}</td><td>{{ money($i->price) }}</td><td>{{ $i->qty }}</td><td>{{ money($i->line_total) }}</td></tr>
    @endforeach
  </table></div>
  <div class="box">
    <div class="sum-row"><span>Subtotal</span><span>{{ money($order->subtotal) }}</span></div>
    @if ($order->discount > 0)<div class="sum-row"><span>Discount {{ $order->coupon_code }}</span><span>- {{ money($order->discount) }}</span></div>@endif
    <div class="sum-row"><span>Shipping</span><span>{{ $order->shipping > 0 ? money($order->shipping) : 'Free' }}</span></div>
    <div class="sum-row total"><span>Total</span><span>{{ money($order->total) }}</span></div>
    <p class="muted">Payment: {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Bank transfer' }} ({{ $order->payment_status }})</p>
    <p><strong>Ship to:</strong> {{ $order->name }}, {{ $order->address }}, {{ $order->city }} {{ $order->postal_code }} &middot; {{ $order->phone }}</p>
  </div>
  @if ($order->status === 'pending')
    <form method="post" action="{{ route('account.order.cancel', $order->order_no) }}" data-confirm="Cancel this order?">
      @csrf
      <button class="btn btn-danger">Cancel order</button>
    </form>
  @endif
@endif
@endsection
