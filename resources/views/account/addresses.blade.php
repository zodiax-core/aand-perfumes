@extends('layouts.account')

@section('account_content')
<h1 class="page-h" style="margin-top:0">My addresses</h1>
<div class="addr-grid">
  @foreach ($addrs as $a)
    <div class="addr">
      <strong>{{ $a->label }}</strong> @if ($a->is_default)<span class="badge st-delivered">Default</span>@endif<br>
      {{ $a->name }}<br>{{ $a->address }}, {{ $a->city }} {{ $a->postal_code }}<br>{{ $a->phone }}<br><br>
      <a href="{{ route('account.addresses', ['edit' => $a->id]) }}">Edit</a>
      @if (!$a->is_default)
        &middot; <form method="post" action="{{ route('account.addresses.default') }}" style="display:inline">@csrf<input type="hidden" name="id" value="{{ $a->id }}"><button class="link">Make default</button></form>
      @endif
      &middot; <form method="post" action="{{ route('account.addresses.delete') }}" style="display:inline" data-confirm="Delete this address?">@csrf<input type="hidden" name="id" value="{{ $a->id }}"><button class="link">Delete</button></form>
    </div>
  @endforeach
</div>

<h3 style="margin-top:30px">{{ $edit ? 'Edit address' : 'Add a new address' }}</h3>
<form method="post" action="{{ route('account.addresses.save') }}" class="form">
  @csrf
  <input type="hidden" name="id" value="{{ $edit->id ?? 0 }}">
  <div class="two">
    <label>Label<input name="label" value="{{ $edit->label ?? 'Home' }}"></label>
    <label>Full name *<input name="name" value="{{ $edit->name ?? $user->name }}" required></label>
  </div>
  <div class="two">
    <label>Phone *<input name="phone" value="{{ $edit->phone ?? $user->phone }}" required></label>
    <label>City *<input name="city" value="{{ $edit->city ?? '' }}" required></label>
  </div>
  <label>Address *<input name="address" value="{{ $edit->address ?? '' }}" required></label>
  <div class="two">
    <label>Province<input name="province" value="{{ $edit->province ?? '' }}"></label>
    <label>Postal code<input name="postal_code" value="{{ $edit->postal_code ?? '' }}"></label>
  </div>
  <button class="btn">{{ $edit ? 'Update address' : 'Add address' }}</button>
  @if ($edit)<a class="btn btn-ghost" href="{{ route('account.addresses') }}">Cancel</a>@endif
</form>
@endsection
