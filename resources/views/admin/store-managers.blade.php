@extends('layouts.admin')

@section('content')
<div class="order-cols">
  <div class="table-wrap"><table class="table">
    <tr><th>Name</th><th>Email</th><th>Orders</th><th>Status</th><th></th></tr>
    @forelse ($managers as $r)
      <tr>
        <td><strong>{{ $r->name }}</strong><br><small class="muted">{{ $r->phone }}</small></td>
        <td>{{ $r->email }}</td>
        <td>{{ (int)$r->total_orders }}<br><small class="muted">{{ (int)$r->pending_orders }} pending</small></td>
        <td>{!! $r->is_active ? '<span class="badge st-delivered">Active</span>' : '<span class="badge st-cancelled">Disabled</span>' !!}</td>
        <td class="actions">
          <form method="post" action="{{ route('admin.store-managers.toggle') }}">@csrf<input type="hidden" name="id" value="{{ $r->id }}"><button class="btn btn-sm btn-ghost">{{ $r->is_active ? 'Disable' : 'Enable' }}</button></form>
          <form method="post" action="{{ route('admin.store-managers.password') }}" onsubmit="var p=prompt('New password (min 8 characters):'); if(!p) return false; this.password.value=p;">@csrf<input type="hidden" name="id" value="{{ $r->id }}"><input type="hidden" name="password" value=""><button class="btn btn-sm btn-ghost">Reset password</button></form>
          <form method="post" action="{{ route('admin.store-managers.delete') }}" data-confirm="Delete this store manager? Their orders will become unassigned.">@csrf<input type="hidden" name="id" value="{{ $r->id }}"><button class="btn btn-sm btn-danger">Delete</button></form>
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="muted">No store managers yet. Add the first one.</td></tr>
    @endforelse
  </table></div>
  <form method="post" action="{{ route('admin.store-managers.add') }}" class="form-card form">
    @csrf
    <h3>Add store manager</h3>
    <label>Name *<input name="name" required></label>
    <label>Email (used to log in) *<input type="email" name="email" required autocomplete="off"></label>
    <label>Phone<input name="phone"></label>
    <label>Password * (min 8 characters)<input type="text" name="password" minlength="8" required autocomplete="off"></label>
    <button class="btn btn-gold btn-block">Add store manager</button>
    <p class="muted">They log in at the same staff login page and only see their own assigned orders.</p>
  </form>
</div>
@endsection
