@php
  $steps = ['pending', 'confirmed', 'processing', 'shipped', 'out_for_delivery', 'delivered'];
  $labels = order_statuses();
  $cancelled = in_array($order->status, ['cancelled', 'returned'], true);
  $cur = array_search($order->status, $steps, true);
  if ($cancelled) {
      $cur = -1;
      foreach ($history as $h) {
          $i = array_search($h->status, $steps, true);
          if ($i !== false) {
              $cur = max($cur, $i);
          }
      }
  }
@endphp
<div class="track">
  @if ($cancelled)
    <div class="alert alert-error">This order was <strong>{{ strtolower($labels[$order->status] ?? $order->status) }}</strong>.</div>
  @endif
  <ol class="steps {{ $cancelled ? 'is-cancelled' : '' }}">
    @foreach ($steps as $i => $s)
      <li class="{{ $i < $cur ? 'done' : ($i === $cur ? ($cancelled ? 'done' : 'current') : '') }}{{ ($order->status === 'delivered' && $i <= $cur) ? ' done' : '' }}">
        <span class="dot">{{ $i + 1 }}</span><span class="lbl">{{ $labels[$s] }}</span>
      </li>
    @endforeach
  </ol>
  @if ($order->courier || $order->tracking_no)
    <p class="courier"><strong>Courier:</strong> {{ $order->courier ?: '-' }} &nbsp; <strong>Tracking no:</strong> {{ $order->tracking_no ?: '-' }}</p>
  @endif
  <h4>Order history</h4>
  <ul class="timeline">
    @foreach ($history->reverse() as $h)
      <li>
        <b>{{ $labels[$h->status] ?? $h->status }}</b>
        <span>{{ $h->created_at ? $h->created_at->format('d M Y, h:i A') : '' }}</span>
        @if ($h->note)<em>{{ $h->note }}</em>@endif
      </li>
    @endforeach
  </ul>
</div>
