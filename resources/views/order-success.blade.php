@extends('layouts.app')

@section('content')
<div class="wrap narrow center">
  <div class="success-mark">{!! icon('check', 34) !!}</div>
  <h1 class="page-h">Thank you, {{ explode(' ', $order->name)[0] }}!</h1>
  <p>Your order <strong>{{ $order->order_no }}</strong> has been placed. A confirmation will be sent to {{ $order->email }}.</p>
  <div class="box left">
    @foreach ($order->items as $i)
      <div class="sum-row"><span>{{ $i->name }} ({{ $i->size_label }}) &times; {{ $i->qty }}</span><span>{{ money($i->line_total) }}</span></div>
    @endforeach
    <div class="sum-row total">
      <span>Total ({{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Bank transfer' }})</span>
      <span>{{ money($order->total) }}</span>
    </div>
  </div>
  @if ($order->payment_method === 'bank')
    <pre class="bank">{{ setting('bank_details') }}</pre>
  @endif
  <p>
    <a class="btn" href="{{ route('track.order', ['no' => $order->order_no, 'contact' => $order->email]) }}">Track this order</a>
    <a class="btn btn-ghost" href="{{ route('shop') }}">Continue shopping</a>
  </p>
</div>
@endsection
