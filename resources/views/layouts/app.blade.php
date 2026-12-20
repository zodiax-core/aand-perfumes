<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ isset($pageTitle) ? $pageTitle . ' | ' . config('app.name') : config('app.name') . ' - ' . setting('site_tagline', 'Premium fragrances') }}</title>
<meta name="description" content="{{ $metaDesc ?? setting('site_tagline') }}">
<meta name="csrf" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.jsx'])
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<script>window.APP = {base: @json(rtrim(url('/'), '/'))};</script>
</head>
<body class="{{ setting('announcement') ? 'has-topbar' : '' }}" data-barba="wrapper">
@if (request()->routeIs('home'))
<div id="cinematic-intro-root" data-props='@json(["brandName" => config("app.name")])'></div>
@endif
@if (setting('announcement'))
<div class="topbar">
  <span class="topbar-dot" aria-hidden="true"></span>
  <span>{{ setting('announcement') }}</span>
</div>
@endif

@php
  $navProps = [
    'brandName' => config('app.name'),
    'homeUrl' => route('home'),
    'shopUrl' => route('shop'),
    'newUrl' => route('shop', ['sort' => 'new']),
    'trackUrl' => route('track.order'),
    'contactUrl' => route('page.show', 'contact-us'),
    'accountUrl' => auth()->check() ? route('account.index') : route('login'),
    'isAuth' => auth()->check(),
    'wishlistUrl' => route('wishlist'),
    'cartUrl' => route('cart'),
    'cartCount' => cart_count(),
    'categories' => nav_categories()->map(fn ($c) => ['name' => $c->name, 'slug' => $c->slug])->values()->all(),
    'initialQuery' => (string) request('q', ''),
  ];
@endphp

<div id="liquid-navbar-root" data-props='@json($navProps)'>
  <header class="min-nav-shell">
    <div class="wrap min-nav-row">
      <div class="min-nav-left">
        <a class="min-nav-link" href="{{ route('shop') }}">Shop all</a>
      </div>
      <a class="min-brand" href="{{ route('home') }}">{{ config('app.name') }}</a>
      <div class="min-nav-right">
        <a class="min-cart-btn" href="{{ route('cart') }}" aria-label="Cart">{!! icon('bag') !!}<span class="min-cart-count" id="cart-count">{{ cart_count() }}</span></a>
      </div>
    </div>
  </header>
</div>

<div data-barba="container" data-barba-namespace="{{ request()->route()?->getName() ?? 'page' }}" class="barba-page-shell">
  <main>
    <div class="wrap">@include('partials.flash')</div>
    @yield('content')
  </main>

  <footer class="site-footer">
    <div class="foot-pink-clouds" aria-hidden="true"></div>
    <div class="foot-top-blur" aria-hidden="true"></div>
    <div class="wrap foot-grid">
      <div class="foot-brand-col">
        <div class="foot-logo">{{ config('app.name') }}</div>
        <p class="foot-tagline">{{ setting('site_tagline') }}</p>
        <p class="foot-contact">
          <span>{{ setting('address') }}</span>
          <span>{{ setting('contact_phone') }}</span>
          <span>{{ setting('contact_email') }}</span>
        </p>
      </div>
      <div class="foot-col">
        <h4>Shop</h4>
        <a href="{{ route('shop') }}">All Perfumes</a>
        @foreach (nav_categories() as $c)
          <a href="{{ route('shop', ['cat' => $c->slug]) }}">{{ $c->name }}</a>
        @endforeach
      </div>
      <div class="foot-col">
        <h4>Help</h4>
        <a href="{{ route('track.order') }}">Track Your Order</a>
        <a href="{{ route('page.show', 'faqs') }}">FAQs</a>
        <a href="{{ route('page.show', 'shipping-policy') }}">Shipping Policy</a>
        <a href="{{ route('page.show', 'return-policy') }}">Return &amp; Exchange</a>
        <a href="{{ route('page.show', 'privacy-policy') }}">Privacy Policy</a>
        <a href="{{ route('page.show', 'terms-and-conditions') }}">Terms &amp; Conditions</a>
        <a href="{{ route('page.show', 'about-us') }}">About Us</a>
        <a href="{{ route('page.show', 'contact-us') }}">Contact Us</a>
      </div>
      <div class="foot-col foot-news-col">
        <h4>Newsletter</h4>
        <p class="foot-news-desc">Get offers and new launches in your inbox.</p>
        <form id="news-form" class="news">
          <input type="email" name="email" placeholder="Your email" required>
          <button class="btn">Subscribe</button>
        </form>
        <p id="news-msg" class="foot-news-desc"></p>
      </div>
    </div>
    <div class="wrap foot-bottom-meta">
      <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
      <span>Crafted for enduring impressions</span>
    </div>
    <div class="foot-giant-brand" aria-hidden="true">{{ config('app.name') }}</div>
  </footer>
</div>

@if (setting('whatsapp'))
<a class="wa" href="https://wa.me/{{ setting('whatsapp') }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">{!! icon('whatsapp', 24) !!}</a>
@endif
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
