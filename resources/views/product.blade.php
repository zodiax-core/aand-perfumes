@extends('layouts.app')

@section('content')
<div class="wrap">
  <div class="crumbs">
    <a href="{{ route('home') }}">Home</a> / <a href="{{ route('shop') }}">Perfumes</a>
    @if ($product->category)
      / <a href="{{ route('shop', ['cat' => $product->category->slug]) }}">{{ $product->category->name }}</a>
    @endif
    / <span>{{ $product->name }}</span>
  </div>

  <div class="pdp">
    <div class="pdp-media">
      @if ($product->image)
        <img class="p-img big" src="{{ asset('uploads/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
      @else
        <div class="p-img big p-empty">{!! icon('image', 34) !!}<span>Photo coming soon</span></div>
      @endif
    </div>
    <div class="pdp-info">
      <small class="muted">{{ ucfirst($product->gender) }} &middot; Eau de Parfum</small>
      <h1>{{ $product->name }}</h1>
      @if ($reviews->isNotEmpty())
        <div class="stars">{!! stars($avg) !!} <small>({{ $reviews->count() }} reviews)</small></div>
      @endif
      <p class="pdp-price" id="pdp-price"></p>
      <p>{{ $product->short_desc }}</p>

      @if ($variants->isNotEmpty())
        <div class="sizes" id="sizes">
          @foreach ($variants as $v)
            @php $out = $v->stock <= 0; @endphp
            <label class="size {{ $out ? 'out' : '' }}">
              <input type="radio" name="variant" value="{{ $v->id }}"
                data-price="{{ $v->effectivePrice() }}"
                data-reg="{{ (float)$v->price }}"
                data-stock="{{ (int)$v->stock }}"
                {{ ($first && $first->id === $v->id) ? 'checked' : '' }}
                {{ $out ? 'disabled' : '' }}>
              <span>{{ $v->size_label }}{{ $out ? ' (sold out)' : '' }}</span>
            </label>
          @endforeach
        </div>
        <p id="stock-note" class="stock-note"></p>
        <div class="buy-row">
          <div class="qty"><button type="button" data-d="-1">&minus;</button><input type="number" id="qty" value="1" min="1"><button type="button" data-d="1">+</button></div>
          <button class="btn" id="add-cart">Add to cart</button>
          <button class="btn btn-ghost wish {{ $wished ? 'on' : '' }}" data-id="{{ $product->id }}" type="button">{!! icon('heart', 18) !!} Wishlist</button>
        </div>
      @endif

      <div class="notes">
        <h4>Fragrance notes</h4>
        <ul>
          <li><b>Top</b> {{ $product->notes_top }}</li>
          <li><b>Heart</b> {{ $product->notes_heart }}</li>
          <li><b>Base</b> {{ $product->notes_base }}</li>
        </ul>
      </div>
      <div class="desc"><h4>About this fragrance</h4><p>{!! nl2br(e($product->description)) !!}</p></div>
    </div>
  </div>

  <section class="section">
    <h2 class="sec-title">Customer reviews</h2>
    @foreach ($reviews as $r)
      <div class="review">
        <div class="stars">{!! stars($r->rating) !!}</div>
        <p>{{ $r->comment }}</p>
        <small class="muted">{{ $r->user->name ?? '' }} &middot; {{ $r->created_at?->format('d M Y') }}</small>
      </div>
    @endforeach
    @if ($reviews->isEmpty())
      <p class="muted">No reviews yet. Be the first to review this fragrance.</p>
    @endif
    @auth
      <form method="post" action="{{ route('product.review', $product->slug) }}" class="form narrow">
        @csrf
        <h4>Write a review</h4>
        <label>Rating
          <select name="rating">
            @for ($i = 5; $i >= 1; $i--)
              <option value="{{ $i }}">{{ $i }} star{{ $i > 1 ? 's' : '' }}</option>
            @endfor
          </select>
        </label>
        <label>Your review <textarea name="comment" rows="3" maxlength="1000" required></textarea></label>
        <button class="btn">Submit review</button>
      </form>
    @else
      <p><a href="{{ route('login') }}">Log in</a> to write a review.</p>
    @endauth
  </section>

  @if ($related->isNotEmpty())
    <section class="section">
      <h2 class="sec-title">You may also like</h2>
      <div class="grid">
        @foreach ($related as $r)
          @include('partials.product-card', ['p' => $r, 'wishlistIds' => $wishlistIds])
        @endforeach
      </div>
    </section>
  @endif
</div>
@endsection
