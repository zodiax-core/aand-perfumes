@extends('layouts.account')

@section('account_content')
<h1 class="page-h" style="margin-top:0">My orders</h1>
@if ($orders->isEmpty())
  <div class="empty"><p>No orders yet.</p><a class="btn" href="{{ route('shop') }}">Start shopping</a></div>
@else
  <div class="table-wrap"><table class="table">
    <tr><th>Order</th><th>Date</th><th>Items</th><th>Payment</th><th>Status</th><th>Total</th><th></th></tr>
    @foreach ($orders as $o)
      <tr>
        <td><strong>{{ $o->order_no }}</strong></td>
        <td>{{ $o->created_at?->format('d M Y') }}</td>
        <td>{{ (int)$o->items_qty }}</td>
        <td>{{ strtoupper($o->payment_method) }} / {{ $o->payment_status }}</td>
        <td>{!! status_badge($o->status) !!}</td>
        <td>{{ money($o->total) }}</td>
        <td><a href="{{ route('account.order.show', $o->order_no) }}">Track / view</a></td>
      </tr>
    @endforeach
  </table></div>
@endif
@endsection
