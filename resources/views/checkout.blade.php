@extends('layouts.app')

@section('content')
<div class="wrap">
  <h1 class="page-h">Checkout</h1>
  @guest
    <p class="muted">Have an account? <a href="{{ route('login') }}">Log in</a> to use saved addresses and track orders from your dashboard. Guest checkout is also fine.</p>
  @endguest
  <form method="post" action="{{ route('checkout.place') }}" class="cart-layout">
    @csrf
    <div class="form">
      <h3>Delivery details</h3>
      <div class="two">
        <label>Full name *<input name="name" value="{{ old('name', $def['name']) }}" required></label>
        <label>Phone *<input name="phone" value="{{ old('phone', $def['phone']) }}" required placeholder="03XXXXXXXXX"></label>
      </div>
      <label>Email *<input type="email" name="email" value="{{ old('email', $def['email']) }}" required></label>
      <label>Address *<input name="address" value="{{ old('address', $def['address']) }}" required placeholder="House, street, area"></label>
      <div class="three">
        <label>City *<input name="city" value="{{ old('city', $def['city']) }}" required></label>
        <label>Province<input name="province" value="{{ old('province', $def['province']) }}"></label>
        <label>Postal code<input name="postal_code" value="{{ old('postal_code', $def['postal_code']) }}"></label>
      </div>
      <label>Order notes (optional)<textarea name="notes" rows="2">{{ old('notes') }}</textarea></label>

      <h3>Payment</h3>
      <label class="radio"><input type="radio" name="payment_method" value="cod" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}> Cash on Delivery</label>
      <label class="radio"><input type="radio" name="payment_method" value="bank" {{ old('payment_method') === 'bank' ? 'checked' : '' }}> Bank transfer</label>
      <pre class="bank" id="bank-box" {{ old('payment_method') === 'bank' ? '' : 'hidden' }}>{{ setting('bank_details') }}</pre>
    </div>
    <aside class="summary">
      <h3>Your order</h3>
      @foreach ($items as $i)
        <div class="sum-row"><span>{{ $i['name'] }} <small>({{ $i['size_label'] }}) &times; {{ $i['qty'] }}</small></span><span>{{ money($i['line']) }}</span></div>
      @endforeach
      <hr>
      <div class="sum-row"><span>Subtotal</span><span>{{ money($totals['subtotal']) }}</span></div>
      @if ($coupon)
        <div class="sum-row"><span>Discount ({{ $coupon->code }})</span><span>- {{ money($totals['discount']) }}</span></div>
      @endif
      <div class="sum-row"><span>Shipping</span><span>{{ $totals['shipping'] ? money($totals['shipping']) : 'Free' }}</span></div>
      <div class="sum-row total"><span>Total</span><span>{{ money($totals['total']) }}</span></div>
      <button class="btn btn-gold btn-block">Place order</button>
      <a class="clear" href="{{ route('cart') }}">&larr; Back to cart</a>
    </aside>
  </form>
</div>
@endsection
