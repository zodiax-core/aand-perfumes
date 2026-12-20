@extends('layouts.admin')

@section('content')
<div class="table-wrap"><table class="table">
  <tr><th>When</th><th>Product</th><th>SKU</th><th>Change</th><th>Balance</th><th>Reason</th><th>Order ref</th><th>By</th></tr>
  @foreach ($logs as $l)
    <tr>
      <td>{{ $l->created_at?->format('d M Y, h:i A') }}</td>
      <td>{{ $l->variant->product->name ?? '' }} ({{ $l->variant->size_label ?? '' }})</td>
      <td>{{ $l->variant->sku ?? '' }}</td>
      <td class="{{ $l->change_qty < 0 ? 'red' : '' }}">{{ $l->change_qty > 0 ? '+' : '' }}{{ $l->change_qty }}</td>
      <td>{{ $l->balance_after }}</td>
      <td>{{ $l->reason }}</td>
      <td>{{ $l->ref }}</td>
      <td>{{ $l->admin->name ?? '-' }}</td>
    </tr>
  @endforeach
</table></div>
@include('partials.pager', ['paginator' => $logs])
<p><a href="{{ route('admin.inventory.index') }}">&larr; Back to inventory</a></p>
@endsection
