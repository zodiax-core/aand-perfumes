@php
  $unread = \App\Models\ContactMessage::where('is_read', false)->count();
  $newOrders = \App\Models\Order::where('status', 'pending')->count();
  $menu = [
      ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard', 'badge' => ''],
      ['route' => 'admin.orders.index', 'match' => 'admin.orders.*', 'label' => 'Orders', 'badge' => $newOrders ?: ''],
      ['route' => 'admin.products.index', 'match' => 'admin.products.*', 'label' => 'Products', 'badge' => ''],
      ['route' => 'admin.categories.index', 'match' => 'admin.categories.*', 'label' => 'Categories', 'badge' => ''],
      ['route' => 'admin.inventory.index', 'match' => 'admin.inventory.*', 'label' => 'Inventory', 'badge' => ''],
      ['route' => 'admin.customers.index', 'match' => 'admin.customers.*', 'label' => 'Customers', 'badge' => ''],
      ['route' => 'admin.coupons.index', 'match' => 'admin.coupons.*', 'label' => 'Coupons', 'badge' => ''],
      ['route' => 'admin.banners.index', 'match' => 'admin.banners.*', 'label' => 'Banners', 'badge' => ''],
      ['route' => 'admin.reviews.index', 'match' => 'admin.reviews.*', 'label' => 'Reviews', 'badge' => ''],
      ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'label' => 'Messages', 'badge' => $unread ?: ''],
      ['route' => 'admin.pages.index', 'match' => 'admin.pages.*', 'label' => 'Pages', 'badge' => ''],
      ['route' => 'admin.reports.index', 'match' => 'admin.reports.*', 'label' => 'Reports', 'badge' => ''],
      ['route' => 'admin.settings.index', 'match' => 'admin.settings.*', 'label' => 'Settings', 'badge' => ''],
  ];
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ ($pageTitle ?? 'Admin') . ' | ' . config('app.name') . ' Admin' }}</title>
<meta name="csrf" content="{{ csrf_token() }}">
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin">
<aside class="sidebar" id="sidebar">
  <div class="brand">{{ config('app.name') }}<small>Admin</small></div>
  <nav>
    @foreach ($menu as $item)
      <a class="{{ request()->routeIs($item['match']) ? 'on' : '' }}" href="{{ route($item['route']) }}">
        {{ $item['label'] }}@if ($item['badge'])<span class="pill">{{ (int)$item['badge'] }}</span>@endif
      </a>
    @endforeach
    <hr>
    <a href="{{ route('home') }}" target="_blank">View store {!! icon('external', 14) !!}</a>
    <a class="{{ request()->routeIs('admin.store-managers.*') ? 'on' : '' }}" href="{{ route('admin.store-managers.index') }}">Store Managers</a>
    <a href="{{ route('admin.logout') }}">Log out</a>
  </nav>
</aside>
<div class="content">
  <header class="admin-bar">
    <button id="menu-btn" class="burger" aria-label="Menu">{!! icon('menu', 22) !!}</button>
    <h1>{{ $pageTitle ?? 'Admin' }}</h1>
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
