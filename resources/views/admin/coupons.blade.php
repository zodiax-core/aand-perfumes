@extends('layouts.admin')

@section('content')
<div class="order-cols">
  <div class="table-wrap"><table class="table">
    <tr><th>Code</th><th>Discount</th><th>Min order</th><th>Used</th><th>Expires</th><th>Status</th><th></th></tr>
    @forelse ($coupons as $c)
      <tr>
        <td><strong>{{ $c->code }}</strong></td>
        <td>{{ $c->type === 'percent' ? (float)$c->value . '%' : money($c->value) }}</td>
        <td>{{ money($c->min_order) }}</td>
        <td>{{ $c->used_count }}{{ $c->max_uses ? ' / ' . $c->max_uses : '' }}</td>
        <td>{{ $c->expires_at ? $c->expires_at->format('d M Y') : 'Never' }}</td>
        <td>{!! $c->is_active ? '<span class="badge st-delivered">Active</span>' : '<span class="badge st-cancelled">Off</span>' !!}</td>
        <td class="actions">
          <a class="btn btn-sm btn-ghost" href="{{ route('admin.coupons.index', ['edit' => $c->id]) }}">Edit</a>
          <form method="post" action="{{ route('admin.coupons.delete') }}" data-confirm="Delete this coupon?">
            @csrf<input type="hidden" name="id" value="{{ $c->id }}"><button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="7" class="muted">No coupons yet.</td></tr>
    @endforelse
  </table></div>
  <form method="post" action="{{ route('admin.coupons.save') }}" class="form-card form">
    @csrf
    <input type="hidden" name="id" value="{{ $edit->id ?? 0 }}">
    <h3>{{ $edit ? 'Edit coupon' : 'Add coupon' }}</h3>
    <label>Code *<input name="code" value="{{ $edit->code ?? '' }}" required style="text-transform:uppercase"></label>
    <div class="two">
      <label>Type
        <select name="type">
          <option value="percent" {{ ($edit->type ?? '') === 'percent' ? 'selected' : '' }}>Percent %</option>
          <option value="fixed" {{ ($edit->type ?? '') === 'fixed' ? 'selected' : '' }}>Fixed amount</option>
        </select>
      </label>
      <label>Value *<input type="number" step="1" min="1" name="value" value="{{ $edit->value ?? '' }}" required></label>
    </div>
    <div class="two">
      <label>Minimum order<input type="number" min="0" name="min_order" value="{{ $edit->min_order ?? 0 }}"></label>
      <label>Max uses (0 = unlimited)<input type="number" min="0" name="max_uses" value="{{ $edit->max_uses ?? 0 }}"></label>
    </div>
    <label>Expires on<input type="date" name="expires_at" value="{{ $edit?->expires_at?->format('Y-m-d') ?? '' }}"></label>
    <div class="check"><label><input type="checkbox" name="is_active" {{ (!$edit || $edit->is_active) ? 'checked' : '' }}> Active</label></div>
    <button class="btn btn-gold">{{ $edit ? 'Update' : 'Add coupon' }}</button>
    @if ($edit)<a class="btn btn-ghost" href="{{ route('admin.coupons.index') }}">Cancel</a>@endif
  </form>
</div>
@endsection
