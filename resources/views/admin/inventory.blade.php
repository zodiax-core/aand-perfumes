@extends('layouts.admin')

@section('content')
<div class="cards">
  <div class="kpi"><span>Units in stock</span><b>{{ number_format($units) }}</b></div>
  <div class="kpi"><span>Stock value (retail)</span><b>{{ money($val) }}</b></div>
</div>
<form class="toolbar" method="get" action="{{ route('admin.inventory.index') }}">
  <input class="grow" name="q" placeholder="Search by product or SKU..." value="{{ $q }}">
  <select name="filter">
    <option value="">All stock</option>
    <option value="low" {{ $filter === 'low' ? 'selected' : '' }}>Low stock</option>
    <option value="out" {{ $filter === 'out' ? 'selected' : '' }}>Out of stock</option>
  </select>
  <button class="btn btn-sm">Filter</button>
</form>
<div class="table-wrap"><table class="table">
  <tr><th>Product</th><th>Size</th><th>SKU</th><th>Stock</th><th>Alert at</th><th>Adjust stock</th></tr>
  @forelse ($variants as $v)
    @php $low = $v->stock <= $v->low_stock_threshold; @endphp
    <tr>
      <td><strong>{{ $v->product_name }}</strong></td>
      <td>{{ $v->size_label }}</td>
      <td>{{ $v->sku }}</td>
      <td>
        <b class="{{ $v->stock <= 0 ? 'red' : '' }}">{{ $v->stock }}</b>
        @if ($v->stock <= 0)<span class="badge st-cancelled">Out</span>
        @elseif ($low)<span class="badge st-pending">Low</span>@endif
      </td>
      <td>{{ $v->low_stock_threshold }}</td>
      <td>
        <form method="post" action="{{ route('admin.inventory.adjust', array_filter(['q' => $q, 'filter' => $filter])) }}" style="display:flex;gap:6px;flex-wrap:wrap">
          @csrf
          <input type="hidden" name="variant_id" value="{{ $v->id }}">
          <select name="type" style="padding:5px"><option value="add">Add</option><option value="remove">Remove</option><option value="set">Set to</option></select>
          <input type="number" name="qty" min="0" style="width:70px;padding:5px" placeholder="Qty" required>
          <input name="reason" style="width:140px;padding:5px" placeholder="Reason (optional)">
          <button class="btn btn-sm">Update</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="6" class="muted">Nothing matches.</td></tr>
  @endforelse
</table></div>

<h3 style="margin-top:28px">Recent stock movements</h3>
<div class="table-wrap"><table class="table">
  <tr><th>When</th><th>Product</th><th>Change</th><th>Balance</th><th>Reason</th><th>Ref / By</th></tr>
  @foreach ($recent as $l)
    <tr>
      <td>{{ $l->created_at?->format('d M, h:i A') }}</td>
      <td>{{ $l->variant->product->name ?? '' }} ({{ $l->variant->size_label ?? '' }})</td>
      <td class="{{ $l->change_qty < 0 ? 'red' : '' }}">{{ $l->change_qty > 0 ? '+' : '' }}{{ $l->change_qty }}</td>
      <td>{{ $l->balance_after }}</td>
      <td>{{ $l->reason }}</td>
      <td>{{ $l->ref ?: ($l->admin->name ?? '-') }}</td>
    </tr>
  @endforeach
</table></div>
<p><a href="{{ route('admin.inventory.log') }}">View full inventory log &rarr;</a></p>
@endsection
