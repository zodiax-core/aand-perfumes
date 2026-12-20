@extends('layouts.admin')

@section('content')
<div class="cards">
  <div class="kpi"><span>Today's sales</span><b>{{ money($today) }}</b><small>{{ $ordersToday }} orders today</small></div>
  <div class="kpi"><span>This month</span><b>{{ money($month) }}</b></div>
  <div class="kpi"><span>Orders to process</span><b>{{ $pending }}</b><a href="{{ route('admin.orders.index', ['status' => 'pending']) }}">View</a></div>
  <div class="kpi"><span>Customers</span><b>{{ $customers }}</b></div>
  <div class="kpi {{ $lowCount ? 'warn' : '' }}"><span>Low stock items</span><b>{{ $lowCount }}</b><a href="{{ route('admin.inventory.index', ['filter' => 'low']) }}">Manage</a></div>
</div>

<div class="cols">
  <div class="panel">
    <h3>Sales, last 7 days</h3>
    <div class="bars">
      @foreach ($days as $d => $t)
        <div class="bar">
          <div class="fill" style="height:{{ round($t / $maxDay * 100) }}%" title="{{ money($t) }}"></div>
          <small>{{ date('D', strtotime($d)) }}</small>
          <em>{{ $t ? number_format($t / 1000, 1) . 'k' : '-' }}</em>
        </div>
      @endforeach
    </div>
  </div>
  <div class="panel">
    <h3>Top selling</h3>
    @if ($top->isEmpty())<p class="muted">No sales yet.</p>@endif
    @foreach ($top as $t)
      <div class="sum-row"><span>{{ $t->name }}</span><span>{{ (int)$t->q }} sold &middot; {{ money($t->rev) }}</span></div>
    @endforeach
  </div>
</div>

<div class="cols">
  <div class="panel wide">
    <h3>Recent orders</h3>
    <div class="table-wrap"><table class="table">
      <tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th><th></th></tr>
      @forelse ($recent as $o)
        <tr>
          <td>{{ $o->order_no }}</td>
          <td>{{ $o->name }}</td>
          <td>{!! status_badge($o->status) !!}</td>
          <td>{{ money($o->total) }}</td>
          <td><a href="{{ route('admin.orders.show', $o->id) }}">Open</a></td>
        </tr>
      @empty
        <tr><td colspan="5" class="muted">No orders yet.</td></tr>
      @endforelse
    </table></div>
  </div>
  <div class="panel">
    <h3>Low stock alerts</h3>
    @if ($low->isEmpty())<p class="muted">All stock levels look healthy.</p>@endif
    @foreach ($low as $v)
      <div class="sum-row">
        <span>{{ $v->product->name ?? '' }} <small>({{ $v->size_label }})</small></span>
        <strong class="{{ $v->stock <= 0 ? 'red' : '' }}">{{ $v->stock }} left</strong>
      </div>
    @endforeach
  </div>
</div>
@endsection
