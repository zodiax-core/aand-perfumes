@extends('layouts.store')

@section('content')
<div class="toolbar">
  <a class="btn btn-sm {{ $filter === '' ? '' : 'btn-ghost' }}" href="{{ route('store.orders.index') }}">All</a>
  <a class="btn btn-sm {{ $filter === 'pending' ? '' : 'btn-ghost' }}" href="{{ route('store.orders.index', ['status' => 'pending']) }}">Pending</a>
  <a class="btn btn-sm {{ $filter === 'delivered' ? '' : 'btn-ghost' }}" href="{{ route('store.orders.index', ['status' => 'delivered']) }}">Delivered</a>
</div>
<div class="table-wrap"><table class="table">
  <tr><th>Order</th><th>Date</th><th>Products</th><th>Status</th><th>Update</th></tr>
  @forelse ($orders as $o)
    @php $locked = in_array($o->status, ['cancelled', 'returned'], true); @endphp
    <tr>
      <td><strong>{{ $o->order_no }}</strong></td>
      <td>{{ $o->created_at?->format('d M Y, h:i A') }}</td>
      <td>
        <ul class="items-list">
          @foreach ($o->items as $it)
            <li>{{ $it->name }} ({{ $it->size_label }}) x {{ $it->qty }}</li>
          @endforeach
        </ul>
      </td>
      <td>{!! store_badge($o->status) !!}</td>
      <td>
        @if ($locked)
          <span class="muted">Locked</span>
        @else
          <form method="post" action="{{ route('store.orders.update', $filter ? ['status' => $filter] : []) }}" class="status-form">
            @csrf
            <input type="hidden" name="id" value="{{ $o->id }}">
            <select name="status">
              <option value="pending" {{ $o->status === 'pending' ? 'selected' : '' }}>Pending</option>
              <option value="delivered" {{ $o->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
            </select>
            <button class="btn btn-sm">Save</button>
          </form>
        @endif
      </td>
    </tr>
  @empty
    <tr><td colspan="5" class="muted">No orders assigned to you yet.</td></tr>
  @endforelse
</table></div>
@include('partials.pager', ['paginator' => $orders])
@endsection
