@extends('layouts.admin')

@section('content')
<form class="toolbar" method="get" action="{{ route('admin.products.index') }}">
  <input class="grow" name="q" placeholder="Search products..." value="{{ $q }}">
  <select name="cat">
    <option value="0">All categories</option>
    @foreach ($cats as $c)
      <option value="{{ $c->id }}" {{ $cat == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
    @endforeach
  </select>
  <button class="btn btn-sm">Filter</button>
  <a class="btn btn-sm btn-gold" href="{{ route('admin.products.edit') }}">+ Add product</a>
</form>

<div class="table-wrap"><table class="table">
  <tr><th></th><th>Name</th><th>Category</th><th>Price from</th><th>Stock</th><th>Status</th><th></th></tr>
  @forelse ($products as $p)
    <tr>
      <td>
        @if ($p->image)
          <img class="thumb-sm" src="{{ asset('uploads/' . $p->image) }}" alt="">
        @else
          <div class="mini">{!! icon('image', 18) !!}</div>
        @endif
      </td>
      <td>
        <strong>{{ $p->name }}</strong><br>
        <small class="muted">{{ ucfirst($p->gender) }}{{ $p->is_featured ? ' · Featured' : '' }}{{ $p->is_new ? ' · New' : '' }}</small>
      </td>
      <td>{{ $catName[$p->category_id] ?? '-' }}</td>
      <td>{{ $p->min_price !== null ? money($p->min_price) : '-' }}</td>
      <td><span class="{{ $p->total_stock <= 0 ? 'red' : '' }}">{{ (int)$p->total_stock }}</span></td>
      <td>{!! $p->is_active ? '<span class="badge st-delivered">Active</span>' : '<span class="badge st-cancelled">Hidden</span>' !!}</td>
      <td class="actions">
        <a class="btn btn-sm btn-ghost" href="{{ route('admin.products.edit', ['id' => $p->id]) }}">Edit</a>
        <form method="post" action="{{ route('admin.products.toggle') }}">
          @csrf
          <input type="hidden" name="id" value="{{ $p->id }}">
          <button class="btn btn-sm btn-ghost">{{ $p->is_active ? 'Hide' : 'Show' }}</button>
        </form>
        <form method="post" action="{{ route('admin.products.destroy') }}" data-confirm="Delete this product and all its sizes?">
          @csrf
          <input type="hidden" name="id" value="{{ $p->id }}">
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="7" class="muted">No products found.</td></tr>
  @endforelse
</table></div>
@include('partials.pager', ['paginator' => $products])
@endsection
