@extends('layouts.account')

@section('account_content')
<h1 class="page-h" style="margin-top:0">Hello, {{ explode(' ', $user->name)[0] }}</h1>
<div class="stat-row">
  <div class="stat"><b>{{ $totalOrders }}</b><span>Total orders</span></div>
  <div class="stat"><b>{{ $activeOrders }}</b><span>Orders in progress</span></div>
  <div class="stat"><b>{{ money($spent) }}</b><span>Total spent</span></div>
</div>
<h3>Recent orders</h3>
@if ($recent->isEmpty())
  <div class="empty"><p>You haven't placed any orders yet.</p><a class="btn" href="{{ route('shop') }}">Start shopping</a></div>
@else
  <div class="table-wrap"><table class="table">
    <tr><th>Order</th><th>Date</th><th>Status</th><th>Total</th><th></th></tr>
    @foreach ($recent as $o)
      <tr>
        <td><strong>{{ $o->order_no }}</strong></td>
        <td>{{ $o->created_at?->format('d M Y') }}</td>
        <td>{!! status_badge($o->status) !!}</td>
        <td>{{ money($o->total) }}</td>
        <td><a href="{{ route('account.order.show', $o->order_no) }}">Track / view</a></td>
      </tr>
    @endforeach
  </table></div>
  <p><a href="{{ route('account.orders') }}">View all orders &rarr;</a> &nbsp; <span class="muted">{{ $wishlistCount }} item(s) in wishlist</span></p>
@endif
@endsection
