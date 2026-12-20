@extends('layouts.admin')

@section('content')
<div class="toolbar">
  <a class="btn btn-sm {{ $status === '' ? '' : 'btn-ghost' }}" href="{{ route('admin.orders.index') }}">All</a>
  @foreach (order_statuses() as $k => $l)
    <a class="btn btn-sm {{ $status === $k ? '' : 'btn-ghost' }}" href="{{ route('admin.orders.index', ['status' => $k]) }}">{{ $l }} ({{ (int)($counts[$k] ?? 0) }})</a>
  @endforeach
</div>
<form class="toolbar" method="get" action="{{ route('admin.orders.index') }}">
  <input type="hidden" name="status" value="{{ $status }}">
  <input class="grow" name="q" placeholder="Order no, name, email or phone..." value="{{ $q }}">
  <input type="date" name="from" value="{{ $from }}">
  <input type="date" name="to" value="{{ $to }}">
  <button class="btn btn-sm">Search</button>
</form>
<div class="table-wrap"><table class="table">
  <tr><th>Order</th><th>Date</th><th>Customer</th><th>City</th><th>Payment</th><th>Status</th><th>Total</th><th>Store</th><th></th></tr>
  @forelse ($orders as $o)
    <tr>
      <td><strong>{{ $o->order_no }}</strong></td>
      <td>{{ $o->created_at?->format('d M Y, h:i A') }}</td>
      <td>{{ $o->name }}<br><small class="muted">{{ $o->phone }}</small></td>
      <td>{{ $o->city }}</td>
      <td>{{ strtoupper($o->payment_method) }}<br><small class="{{ $o->payment_status === 'paid' ? '' : 'red' }}">{{ $o->payment_status }}</small></td>
      <td>{!! status_badge($o->status) !!}</td>
      <td>{{ money($o->total) }}</td>
      <td>
        <form method="post" action="{{ route('admin.orders.assign') }}" class="assign-form">
          @csrf
          <input type="hidden" name="id" value="{{ $o->id }}">
          <input type="hidden" name="back" value="{{ request()->getQueryString() ?? '' }}">
          <select name="store_id" onchange="this.form.submit()">
            <option value="0">Unassigned</option>
            @foreach ($stores as $sm)
              <option value="{{ $sm->id }}" {{ (int)$o->store_id === (int)$sm->id ? 'selected' : '' }}>{{ $sm->name }}</option>
            @endforeach
          </select>
        </form>
      </td>
      <td class="actions">
        <a class="btn btn-sm btn-ghost" href="{{ route('admin.orders.show', $o->id) }}">Open</a>
        <a class="btn btn-sm btn-ghost" target="_blank" href="{{ route('admin.orders.invoice', $o->id) }}">Invoice</a>
      </td>
    </tr>
  @empty
    <tr><td colspan="9" class="muted">No orders found.</td></tr>
  @endforelse
</table></div>
@include('partials.pager', ['paginator' => $orders])
@endsection
