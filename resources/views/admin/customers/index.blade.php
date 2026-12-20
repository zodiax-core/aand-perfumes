@extends('layouts.admin')

@section('content')
<form class="toolbar" method="get" action="{{ route('admin.customers.index') }}">
  <input class="grow" name="q" placeholder="Search name, email or phone..." value="{{ $q }}">
  <button class="btn btn-sm">Search</button>
</form>
<div class="table-wrap"><table class="table">
  <tr><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Spent</th><th>Joined</th><th>Status</th><th></th></tr>
  @forelse ($customers as $u)
    <tr>
      <td><strong>{{ $u->name }}</strong></td>
      <td>{{ $u->email }}</td>
      <td>{{ $u->phone }}</td>
      <td>{{ (int)$u->orders_count }}</td>
      <td>{{ money($u->spent ?? 0) }}</td>
      <td>{{ $u->created_at?->format('d M Y') }}</td>
      <td>{!! $u->is_active ? '<span class="badge st-delivered">Active</span>' : '<span class="badge st-cancelled">Blocked</span>' !!}</td>
      <td class="actions">
        <a class="btn btn-sm btn-ghost" href="{{ route('admin.customers.show', $u->id) }}">View</a>
        <form method="post" action="{{ route('admin.customers.toggle') }}" data-confirm="Change this customer's access?">
          @csrf<input type="hidden" name="id" value="{{ $u->id }}"><button class="btn btn-sm btn-ghost">{{ $u->is_active ? 'Block' : 'Unblock' }}</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="8" class="muted">No customers found.</td></tr>
  @endforelse
</table></div>
@include('partials.pager', ['paginator' => $customers])
@endsection
