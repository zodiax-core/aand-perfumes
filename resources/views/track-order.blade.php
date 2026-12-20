@extends('layouts.app')

@section('content')
<div class="wrap narrow">
  <h1 class="page-h">Track your order</h1>
  <form method="get" action="{{ route('track.order') }}" class="form">
    <label>Order number<input name="no" value="{{ $no }}" placeholder="e.g. AP241205ABC12" required></label>
    <label>Email or phone used at checkout<input name="contact" value="{{ $contact }}" required></label>
    <button class="btn btn-gold">Track order</button>
  </form>
  @if ($msg)
    <div class="alert alert-error">{{ $msg }}</div>
  @endif
  @if ($order)
    <div class="box">
      <div class="sum-row"><span>Order</span><strong>{{ $order->order_no }}</strong></div>
      <div class="sum-row"><span>Placed on</span><span>{{ $order->created_at?->format('d M Y, h:i A') }}</span></div>
      <div class="sum-row"><span>Status</span>{!! status_badge($order->status) !!}</div>
      <div class="sum-row"><span>Total</span><span>{{ money($order->total) }} ({{ $order->payment_status }})</span></div>
      @include('partials.tracking', ['order' => $order, 'history' => $order->statusHistory])
    </div>
  @endif
</div>
@endsection
