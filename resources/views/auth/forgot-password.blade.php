@extends('layouts.app')

@section('content')
<div class="wrap auth">
  <h1 class="page-h">Reset your password</h1>
  @if (!empty($devLink))
    <div class="alert alert-info"><strong>Dev mode:</strong> no mail server on XAMPP, so use this link:<br><a href="{{ $devLink }}">{{ $devLink }}</a></div>
  @endif
  <form method="post" action="{{ route('password.forgot.post') }}" class="form">
    @csrf
    <label>Your account email<input type="email" name="email" required autofocus></label>
    <button class="btn btn-gold btn-block">Send reset link</button>
  </form>
  <p class="center"><a href="{{ route('login') }}">Back to login</a></p>
</div>
@endsection
