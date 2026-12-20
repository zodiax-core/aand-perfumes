@extends('layouts.app')

@section('content')
<div class="wrap acct">
  <aside class="acct-nav">
    <a class="{{ request()->routeIs('account.index') ? 'on' : '' }}" href="{{ route('account.index') }}">Dashboard</a>
    <a class="{{ request()->routeIs('account.orders*') ? 'on' : '' }}" href="{{ route('account.orders') }}">My Orders</a>
    <a class="{{ request()->routeIs('account.addresses*') ? 'on' : '' }}" href="{{ route('account.addresses') }}">Addresses</a>
    <a class="{{ request()->routeIs('account.profile*') ? 'on' : '' }}" href="{{ route('account.profile') }}">Profile &amp; Password</a>
    <a href="{{ route('wishlist') }}">Wishlist</a>
    <a href="{{ route('track.order') }}">Track an order</a>
    @if (auth()->user()->role === 'admin')
      <a href="{{ route('admin.dashboard') }}">Admin panel</a>
    @endif
    <form method="post" action="{{ route('logout') }}" style="margin:0">
      @csrf
      <button type="submit" class="link" style="display:block;width:100%;text-align:left;padding:10px 14px">Log out</button>
    </form>
  </aside>
  <section>
    @yield('account_content')
  </section>
</div>
@endsection
