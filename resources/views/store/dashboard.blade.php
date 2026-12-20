@extends('layouts.store')

@section('content')
<div class="cards">
  <div class="kpi"><span>Assigned to me</span><b>{{ $total }}</b></div>
  <div class="kpi {{ $pending ? 'warn' : '' }}"><span>Pending</span><b>{{ $pending }}</b><a href="{{ route('store.orders.index', ['status' => 'pending']) }}">View</a></div>
  <div class="kpi"><span>Delivered</span><b>{{ $delivered }}</b><small>{{ $deliveredToday }} today</small></div>
</div>
<div class="panel">
  <h3>Pending orders</h3>
  <div class="table-wrap"><table class="table">
    <tr><th>Order</th><th>Date</th><th>Items</th><th></th></tr>
    @forelse ($recent as $o)
      <tr>
        <td><strong>{{ $o->order_no }}</strong></td>
        <td>{{ $o->created_at?->format('d M, h:i A') }}</td>
        <td>
          <ul class="items-list">
            @foreach ($o->items as $it)
              <li>{{ $it->name }} ({{ $it->size_label }}) x {{ $it->qty }}</li>
            @endforeach
          </ul>
        </td>
        <td><a class="btn btn-sm btn-ghost" href="{{ route('store.orders.index', ['status' => 'pending']) }}">Update</a></td>
      </tr>
    @empty
      <tr><td colspan="4" class="muted">No pending orders. Nice work.</td></tr>
    @endforelse
  </table></div>
</div>
@endsection
