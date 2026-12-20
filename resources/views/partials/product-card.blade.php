@php
  $on = $p->min_price !== null && (float)$p->min_price < (float)$p->min_regular;
  $link = route('product.show', $p->slug);
  $wished = in_array((int)$p->id, $wishlistIds ?? [], true);
@endphp
<article class="card pcard">
  <div class="pcard-frame">
    <a class="card-media pcard-media" href="{{ $link }}">
      @if ($p->image)
        <img class="p-img" src="{{ asset('uploads/' . $p->image) }}" alt="{{ $p->name }}" loading="lazy" decoding="async">
      @else
        <div class="p-img p-empty">{!! icon('image', 34) !!}<span>Photo coming soon</span></div>
      @endif
      <div class="pcard-badges">
        @if ($p->is_new)<span class="tag">New</span>@endif
        @if ($on)<span class="tag tag-sale">Sale</span>@endif
        @if ((int)$p->total_stock <= 0)<span class="tag tag-out">Sold out</span>@endif
      </div>
    </a>
    <button class="wish pcard-wish {{ $wished ? 'on' : '' }}" data-id="{{ $p->id }}" title="Add to wishlist" aria-label="Add to wishlist">{!! icon('heart', 17) !!}</button>
  </div>
  <div class="card-body pcard-body">
    <div class="pcard-meta">
      <span class="pcard-cat">{{ ucfirst((string) $p->gender) }} &middot; Eau de Parfum</span>
      <p class="price pcard-price">@if ($on)<s>{{ money($p->min_regular) }}</s> @endif<span>{{ money($p->min_price ?? 0) }}</span></p>
    </div>
    <h3><a href="{{ $link }}">{{ $p->name }}</a></h3>
    @if ($p->short_desc)
      <p class="pcard-notes">{{ $p->short_desc }}</p>
    @endif
  </div>
</article>
