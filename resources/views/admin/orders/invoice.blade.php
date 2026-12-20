<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Invoice {{ $order->order_no }}</title>
<style>
body{font-family:Arial,sans-serif;color:#111;max-width:780px;margin:30px auto;padding:0 20px;font-size:14px}
h1{margin:0;letter-spacing:.1em}.row{display:flex;justify-content:space-between;gap:20px;margin:20px 0}
table{width:100%;border-collapse:collapse}th,td{border-bottom:1px solid #ddd;padding:9px 6px;text-align:left}th{background:#f4f4f4}.r{text-align:right}
.tot td{border:0;padding:4px 6px}.big{font-size:16px;font-weight:bold}.no-print{margin-bottom:20px}
@media print{.no-print{display:none}}
</style>
</head>
<body>
<div class="no-print"><button onclick="window.print()">Print</button></div>
<h1>{{ config('app.name') }}</h1>
<div>{{ setting('address') }} &middot; {{ setting('contact_phone') }} &middot; {{ setting('contact_email') }}</div>
<div class="row">
  <div><strong>Bill / ship to</strong><br>{{ $order->name }}<br>{{ $order->address }}<br>{{ $order->city }} {{ $order->postal_code }}<br>{{ $order->phone }}</div>
  <div class="r"><strong>Invoice</strong> {{ $order->order_no }}<br>Date: {{ $order->created_at?->format('d M Y') }}<br>Payment: {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Bank transfer' }} ({{ $order->payment_status }})</div>
</div>
<table>
  <tr><th>Item</th><th>Size</th><th class="r">Price</th><th class="r">Qty</th><th class="r">Total</th></tr>
  @foreach ($order->items as $i)
    <tr><td>{{ $i->name }}</td><td>{{ $i->size_label }}</td><td class="r">{{ money($i->price) }}</td><td class="r">{{ $i->qty }}</td><td class="r">{{ money($i->line_total) }}</td></tr>
  @endforeach
</table>
<table class="tot" style="width:300px;margin-left:auto;margin-top:10px">
  <tr><td>Subtotal</td><td class="r">{{ money($order->subtotal) }}</td></tr>
  @if ($order->discount > 0)<tr><td>Discount</td><td class="r">- {{ money($order->discount) }}</td></tr>@endif
  <tr><td>Shipping</td><td class="r">{{ money($order->shipping) }}</td></tr>
  <tr class="big"><td>Total</td><td class="r">{{ money($order->total) }}</td></tr>
</table>
<p style="margin-top:40px;color:#666">Thank you for shopping with {{ config('app.name') }}.</p>
</body>
</html>
