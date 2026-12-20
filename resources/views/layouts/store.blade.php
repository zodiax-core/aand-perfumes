<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ ($pageTitle ?? 'Store') . ' | ' . config('app.name') }}</title>
<meta name="csrf" content="{{ csrf_token() }}">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Cormorant+Garamond:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin">
<aside class="sidebar" id="sidebar">
  <div class="brand">{{ config('app.name') }}<small>Store</small></div>
  <nav>
    <a class="{{ request()->routeIs('store.dashboard') ? 'on' : '' }}" href="{{ route('store.dashboard') }}">Dashboard</a>
    <a class="{{ request()->routeIs('store.orders.*') ? 'on' : '' }}" href="{{ route('store.orders.index') }}">Orders</a>
    <hr>
    <a href="{{ route('admin.logout') }}">Log out</a>
  </nav>
</aside>
<div class="content">
  <header class="admin-bar">
    <button id="menu-btn" class="burger" aria-label="Menu">{!! icon('menu', 22) !!}</button>
    <h1>{{ $pageTitle ?? 'Store' }}</h1>
    <span class="who">{{ auth()->user()->name }}</span>
  </header>
  <div class="inner">
    @include('partials.flash')
    @yield('content')
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('assets/js/admin.js') }}"></script>
</body>
</html>
