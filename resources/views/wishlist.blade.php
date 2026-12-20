@extends('layouts.app')

@section('content')
<div class="wrap">
  <h1 class="page-h">My wishlist</h1>
  @if ($products->isEmpty())
    <div class="empty">
      <h3>Nothing saved yet</h3>
      <p>Tap the heart on any perfume to save it here.</p>
      <a class="btn" href="{{ route('shop') }}">Browse perfumes</a>
    </div>
  @else
    <div class="grid">
      @foreach ($products as $p)
        @include('partials.product-card', ['p' => $p, 'wishlistIds' => $wishlistIds])
      @endforeach
    </div>
  @endif
</div>
@endsection
