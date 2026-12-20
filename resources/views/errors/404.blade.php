@extends('layouts.app')

@section('content')
<div class="wrap narrow center" style="padding:70px 18px">
  <h1 class="page-h">Page not found</h1>
  <p class="muted">The page you are looking for doesn't exist or may have moved.</p>
  <a class="btn btn-gold" href="{{ route('home') }}">Back to home</a>
</div>
@endsection
