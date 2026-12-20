@extends('layouts.app')

@section('content')
@php
  $heroSource = $featured->isNotEmpty() ? $featured : $new;
  $heroProducts = $heroSource->map(function ($p) {
      $firstVariant = $p->variants?->firstWhere('stock', '>', 0) ?? $p->variants?->first();
      return [
          'id' => $p->id,
          'name' => $p->name,
          'slug' => $p->slug,
          'url' => route('product.show', $p->slug),
          'category' => $p->category?->name ?? 'Eau de Parfum',
          'gender' => ucfirst((string) $p->gender),
          'short_desc' => $p->short_desc,
          'price_formatted' => money($p->min_price ?? ($firstVariant?->effectivePrice() ?? 0)),
      ];
  })->values()->all();

  $trioDefs = [
      [
          'key' => 'pink',
          'edition' => 'Pink Edition',
          'title' => 'Velvet Rose',
          'notes' => 'Damask Rose · Lychee · White Musk',
          'cloud' => asset('assets/images/cloud-pink.jpg'),
          'bottle' => asset('assets/hero/pink-bottle.png'),
          'swatch' => '#E58FA6',
          'fallback_url' => route('shop', ['cat' => 'women']),
          'fallback_price' => money(4800),
      ],
      [
          'key' => 'yellow',
          'edition' => 'Yellow Edition',
          'title' => 'Saffron Gold',
          'notes' => 'Bergamot · Golden Saffron · Warm Amber',
          'cloud' => asset('assets/images/cloud-yellow.jpg'),
          'bottle' => asset('assets/hero/yellow-bottle.png'),
          'swatch' => '#E6BF4E',
          'fallback_url' => route('shop', ['cat' => 'unisex']),
          'fallback_price' => money(5200),
      ],
      [
          'key' => 'blue',
          'edition' => 'Blue Edition',
          'title' => 'Citrus Lagoon',
          'notes' => 'Sea Salt · Blue Neroli · Cedarwood',
          'cloud' => asset('assets/images/cloud-blue.jpg'),
          'bottle' => asset('assets/hero/blue-bottle.png'),
          'swatch' => '#5A90D6',
          'fallback_url' => route('shop', ['cat' => 'men']),
          'fallback_price' => money(4950),
      ],
  ];

  $trioCards = collect($trioDefs)->map(function ($def, $i) use ($heroProducts) {
      $match = $heroProducts[$i] ?? null;
      return array_merge($def, [
          'display_name' => $match['name'] ?? $def['title'],
          'display_price' => $match['price_formatted'] ?? $def['fallback_price'],
          'url' => $match['url'] ?? $def['fallback_url'],
      ]);
  });
@endphp

<div
  id="hero-stage-root"
  data-props='@json(["products" => $heroProducts, "shopUrl" => route("shop")])'
></div>

<section class="perks-strip wrap" data-reveal>
  <div class="perk-pill">{!! icon('truck', 20) !!}<div><strong>Free shipping</strong><span>over {{ money(setting('free_shipping_min', 5000)) }}</span></div></div>
  <div class="perk-pill">{!! icon('cash', 20) !!}<div><strong>Cash on delivery</strong><span>all over Pakistan</span></div></div>
  <div class="perk-pill">{!! icon('clock', 20) !!}<div><strong>Fast dispatch</strong><span>3-5 working days</span></div></div>
  <div class="perk-pill">{!! icon('pin', 20) !!}<div><strong>Live tracking</strong><span>real-time updates</span></div></div>
</section>

<section class="atelier-showcase section" data-reveal>
  <!-- Stationary richer pink cloud backdrop + blurry top/bottom blends + transparent pink branch -->
  <div class="atelier-pink-clouds" aria-hidden="true"></div>
  <div class="atelier-top-blur" aria-hidden="true"></div>
  <div class="atelier-bottom-blur" aria-hidden="true"></div>
  <img
    src="{{ asset('assets/images/pink-branch.png') }}"
    alt=""
    class="atelier-branch"
    aria-hidden="true"
    loading="lazy"
    decoding="async"
  >

  <div class="wrap atelier-inner">
    <div class="atelier-head">
      <div>
        <span class="atelier-eyebrow">The Signature Trio</span>
        <h2 class="atelier-title">
          <strong class="atelier-title-sans">Three moods.</strong>
          <em class="atelier-title-serif">Crafted in small batches.</em>
        </h2>
      </div>
      <a href="{{ route('shop') }}" class="atelier-link">Explore full collection</a>
    </div>

    <div class="atelier-grid">
      @foreach ($trioCards as $idx => $card)
        <a
          href="{{ $card['url'] }}"
          class="atelier-card {{ $idx === 1 ? 'atelier-card-elevated' : '' }}"
          @if ($idx === 1) data-parallax="-0.025" @endif
        >
          <div class="atelier-card-stage">
            <img
              src="{{ $card['cloud'] }}"
              alt=""
              class="atelier-card-cloud"
              aria-hidden="true"
              loading="lazy"
              decoding="async"
            >
            <span class="atelier-edition-badge">
              <i style="background:{{ $card['swatch'] }}"></i>
              {{ $card['edition'] }}
            </span>
            <img
              src="{{ $card['bottle'] }}"
              alt="{{ $card['display_name'] }}"
              class="atelier-card-bottle"
              loading="lazy"
              decoding="async"
            >
            <div class="atelier-card-overlay">
              <div class="atelier-overlay-left">
                <h3>{{ $card['display_name'] }}</h3>
                <p>{{ $card['notes'] }}</p>
              </div>
              <span class="atelier-price-tag">{{ $card['display_price'] }}</span>
            </div>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>

<section class="section home-section-block bestseller-section" data-reveal>
  <div class="wrap sec-head">
    <div>
      <span class="sec-kicker">Most Loved</span>
      <h2 class="sec-title" data-split>Best sellers</h2>
    </div>
    <div class="bestseller-head-right">
      <div class="bestseller-nav" aria-label="Best sellers controls">
        <button type="button" class="bs-arrow bs-prev" aria-label="Previous fragrance">&larr;</button>
        <button type="button" class="bs-arrow bs-next" aria-label="Next fragrance">&rarr;</button>
      </div>
      <a class="sec-pill-link" href="{{ route('shop') }}">View all</a>
    </div>
  </div>
  <div class="bestseller-carousel" data-bs-carousel>
    <div class="bestseller-viewport">
      <div class="bestseller-track">
        @foreach ($featured as $p)
          <div class="bestseller-slide">
            @include('partials.product-card', ['p' => $p, 'wishlistIds' => $wishlistIds])
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<section class="wrap section home-section-block" data-reveal>
  <div class="sec-head">
    <div>
      <span class="sec-kicker">Curated Families</span>
      <h2 class="sec-title" data-split>Shop by category</h2>
    </div>
    <a class="sec-pill-link" href="{{ route('shop') }}">Explore all</a>
  </div>
  <div class="cat-grid">
    @foreach ($cats as $i => $c)
      <a class="cat-tile" href="{{ route('shop', ['cat' => $c->slug]) }}">
        <small class="cat-num">0{{ $i + 1 }}</small>
        <div>
          <span>{{ $c->name }}</span>
          <small>{{ (int)$c->n }} fragrances</small>
        </div>
      </a>
    @endforeach
  </div>
</section>

<section class="band-editorial wrap" data-reveal data-parallax="-0.025">
  <div class="band-card">
    <div class="band-copy">
      <span class="band-eyebrow">Discovery Experience</span>
      <h2 data-split>Find your signature scent</h2>
      <p>Six curated travel sprays crafted to evolve on skin from morning citrus to midnight oud.</p>
    </div>
    <a class="btn btn-round" href="{{ route('shop', ['cat' => 'gift-sets']) }}">Shop discovery sets</a>
  </div>
</section>

<section class="wrap section home-section-block" data-reveal>
  <div class="sec-head">
    <div>
      <span class="sec-kicker">Freshly Bottled</span>
      <h2 class="sec-title" data-split>New arrivals</h2>
    </div>
    <a class="sec-pill-link" href="{{ route('shop', ['sort' => 'new']) }}">View all</a>
  </div>
  <div class="grid">
    @foreach ($new as $p)
      @include('partials.product-card', ['p' => $p, 'wishlistIds' => $wishlistIds])
    @endforeach
  </div>
</section>

@if ($reviews->isNotEmpty())
<section class="wrap section home-section-block" data-reveal>
  <div class="sec-head">
    <div>
      <span class="sec-kicker">Verified Impressions</span>
      <h2 class="sec-title" data-split>What customers say</h2>
    </div>
  </div>
  <div class="reviews-row">
    @foreach ($reviews as $r)
      <blockquote class="review-pill">
        <div class="stars">{!! stars($r->rating) !!}</div>
        <p>{{ $r->comment }}</p>
        <footer>{{ $r->user->name ?? '' }} &middot; {{ $r->product->name ?? '' }}</footer>
      </blockquote>
    @endforeach
  </div>
</section>
@endif
@endsection
