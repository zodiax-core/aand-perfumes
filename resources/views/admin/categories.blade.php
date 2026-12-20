@extends('layouts.admin')

@section('content')
<div class="order-cols">
  <div class="table-wrap"><table class="table">
    <tr><th>Name</th><th>Slug</th><th>Products</th><th>Order</th><th>Status</th><th></th></tr>
    @foreach ($cats as $c)
      <tr>
        <td><strong>{{ $c->name }}</strong></td>
        <td>{{ $c->slug }}</td>
        <td>{{ (int)$c->n }}</td>
        <td>{{ (int)$c->sort_order }}</td>
        <td>{!! $c->is_active ? '<span class="badge st-delivered">Active</span>' : '<span class="badge st-cancelled">Hidden</span>' !!}</td>
        <td class="actions">
          <a class="btn btn-sm btn-ghost" href="{{ route('admin.categories.index', ['edit' => $c->id]) }}">Edit</a>
          <form method="post" action="{{ route('admin.categories.delete') }}" data-confirm="Delete this category?">
            @csrf<input type="hidden" name="id" value="{{ $c->id }}"><button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
  </table></div>
  <form method="post" action="{{ route('admin.categories.save') }}" class="form-card form">
    @csrf
    <input type="hidden" name="id" value="{{ $edit->id ?? 0 }}">
    <h3>{{ $edit ? 'Edit category' : 'Add category' }}</h3>
    <label>Name *<input name="name" value="{{ $edit->name ?? '' }}" required></label>
    <label>Description<input name="description" value="{{ $edit->description ?? '' }}"></label>
    <label>Sort order<input type="number" name="sort_order" value="{{ $edit->sort_order ?? 0 }}"></label>
    <div class="check"><label><input type="checkbox" name="is_active" {{ (!$edit || $edit->is_active) ? 'checked' : '' }}> Visible in store</label></div>
    <button class="btn btn-gold">{{ $edit ? 'Update' : 'Add category' }}</button>
    @if ($edit)<a class="btn btn-ghost" href="{{ route('admin.categories.index') }}">Cancel</a>@endif
  </form>
</div>
@endsection
