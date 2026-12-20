@extends('layouts.app')

@section('content')
<div class="wrap">
  <div class="crumbs"><a href="{{ route('home') }}">Home</a> / <span>{{ $title }}</span></div>
  <h1 class="page-h">{{ $title }} <small>({{ $products->total() }})</small></h1>
  @if ($currentCat && $currentCat->description)
    <p class="muted">{{ $currentCat->description }}</p>
  @endif

  <div class="shop-layout">
    <aside class="filters">
      <details id="filter-box" open>
        <summary>Filters</summary>
        <form method="get" action="{{ route('shop') }}">
          @if ($q !== '')
            <input type="hidden" name="q" value="{{ $q }}">
          @endif
          <h4>Category</h4>
          <label><input type="radio" name="cat" value="" {{ $catSlug === '' ? 'checked' : '' }}> All</label>
          @foreach ($cats as $c)
            <label><input type="radio" name="cat" value="{{ $c->slug }}" {{ $catSlug === $c->slug ? 'checked' : '' }}> {{ $c->name }}</label>
          @endforeach
          <h4>For</h4>
          <label><input type="radio" name="gender" value="" {{ $gender === '' ? 'checked' : '' }}> Everyone</label>
          @foreach (['men' => 'Men', 'women' => 'Women', 'unisex' => 'Unisex'] as $k => $v)
            <label><input type="radio" name="gender" value="{{ $k }}" {{ $gender === $k ? 'checked' : '' }}> {{ $v }}</label>
          @endforeach
          <h4>Price (Rs.)</h4>
          <div class="two">
            <input type="number" name="min" placeholder="Min" value="{{ $min ?: '' }}">
            <input type="number" name="max" placeholder="Max" value="{{ $max ?: '' }}">
          </div>
          <h4>Sort by</h4>
          <select name="sort">
            @foreach (['featured' => 'Featured', 'new' => 'Newest', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'name' => 'Name A-Z'] as $k => $v)
              <option value="{{ $k }}" {{ $sort === $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
          </select>
          <button class="btn btn-block">Apply filters</button>
          <a class="clear" href="{{ route('shop') }}">Clear all</a>
        </form>
      </details>
    </aside>
    <section>
      @if ($products->isEmpty())
        <div class="empty">
          <h3>No perfumes found</h3>
          <p>Try changing your filters or search term.</p>
          <a class="btn" href="{{ route('shop') }}">View all perfumes</a>
        </div>
      @else
        <div class="grid g3">
          @foreach ($products as $p)
            @include('partials.product-card', ['p' => $p, 'wishlistIds' => $wishlistIds])
          @endforeach
        </div>
        @include('partials.pager', ['paginator' => $products])
      @endif
    </section>
  </div>
</div>
@endsection
