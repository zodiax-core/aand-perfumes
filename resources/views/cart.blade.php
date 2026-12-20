@extends('layouts.app')

@section('content')
<div class="wrap">
  <h1 class="page-h">Shopping cart</h1>
  @if (!$items)
    <div class="empty">
      <h3>Your cart is empty</h3>
      <p>Find a fragrance you love.</p>
      <a class="btn" href="{{ route('shop') }}">Continue shopping</a>
    </div>
  @else
    <div class="cart-layout">
      <div class="cart-list">
        @foreach ($items as $i)
          <div class="cart-row" data-vid="{{ $i['id'] }}">
            <a class="thumb" href="{{ route('product.show', $i['slug']) }}">
              @if ($i['image'])
                <img class="p-img sm" src="{{ asset('uploads/' . $i['image']) }}" alt="{{ $i['name'] }}" loading="lazy">
              @else
                <div class="p-img sm p-empty">{!! icon('image', 34) !!}<span>Photo coming soon</span></div>
              @endif
            </a>
            <div class="grow">
              <a href="{{ route('product.show', $i['slug']) }}"><strong>{{ $i['name'] }}</strong></a>
              <div class="muted">{{ $i['size_label'] }} &middot; {{ money($i['unit']) }}</div>
              @if ($i['qty'] > $i['stock'])
                <div class="alert alert-error">Only {{ $i['stock'] }} in stock. Please reduce the quantity.</div>
              @endif
            </div>
            <div class="qty"><button type="button" data-d="-1">&minus;</button><input type="number" class="cart-qty" value="{{ $i['qty'] }}" min="1" max="{{ max(1, $i['stock']) }}"><button type="button" data-d="1">+</button></div>
            <div class="line">{{ money($i['line']) }}</div>
            <button class="rm" title="Remove" aria-label="Remove">{!! icon('close', 18) !!}</button>
          </div>
        @endforeach
      </div>
      <aside class="summary">
        <h3>Order summary</h3>
        <div class="sum-row"><span>Subtotal</span><span>{{ money($totals['subtotal']) }}</span></div>
        @if ($coupon)
          <div class="sum-row"><span>Discount ({{ $coupon->code }})</span><span>- {{ money($totals['discount']) }}</span></div>
        @endif
        <div class="sum-row"><span>Shipping</span><span>{{ $totals['shipping'] ? money($totals['shipping']) : 'Free' }}</span></div>
        <div class="sum-row total"><span>Total</span><span>{{ money($totals['total']) }}</span></div>
        @if ($coupon)
          <form method="post" action="{{ route('cart.coupon.remove') }}" class="coupon">@csrf<button class="link">Remove coupon</button></form>
        @else
          <form method="post" action="{{ route('cart.coupon.apply') }}" class="coupon">@csrf<input name="code" placeholder="Coupon code"><button class="btn btn-sm">Apply</button></form>
        @endif
        <a class="btn btn-block" href="{{ route('checkout') }}">Proceed to checkout</a>
        <a class="clear" href="{{ route('shop') }}">Continue shopping</a>
      </aside>
    </div>
  @endif
</div>
@endsection
