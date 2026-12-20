@extends('layouts.admin')

@section('content')
<p><a href="{{ route('admin.customers.index') }}">&larr; All customers</a></p>
<div class="cards">
  <div class="kpi"><span>Customer</span><b style="font-size:1.3rem">{{ $customer->name }}</b><small>{{ $customer->email }}<br>{{ $customer->phone }}</small></div>
  <div class="kpi"><span>Orders</span><b>{{ $orders->count() }}</b></div>
  <div class="kpi"><span>Lifetime spend</span><b>{{ money($spent) }}</b></div>
  <div class="kpi"><span>Joined</span><b style="font-size:1.3rem">{{ $customer->created_at?->format('d M Y') }}</b></div>
</div>
<h3>Orders</h3>
<div class="table-wrap"><table class="table">
  <tr><th>Order</th><th>Date</th><th>Status</th><th>Total</th><th></th></tr>
  @forelse ($orders as $x)
    <tr><td>{{ $x->order_no }}</td><td>{{ $x->created_at?->format('d M Y') }}</td><td>{!! status_badge($x->status) !!}</td><td>{{ money($x->total) }}</td><td><a href="{{ route('admin.orders.show', $x->id) }}">Open</a></td></tr>
  @empty
    <tr><td colspan="5" class="muted">No orders.</td></tr>
  @endforelse
</table></div>
<h3 style="margin-top:24px">Saved addresses</h3>
<div class="addr-grid">
  @forelse ($addrs as $x)
    <div class="addr"><strong>{{ $x->label }}</strong><br>{{ $x->name }}<br>{{ $x->address }}, {{ $x->city }}<br>{{ $x->phone }}</div>
  @empty
    <p class="muted">No saved addresses.</p>
  @endforelse
</div>
@endsection
