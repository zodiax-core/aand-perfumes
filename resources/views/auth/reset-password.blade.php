@extends('layouts.app')

@section('content')
<div class="wrap auth">
  <h1 class="page-h">Choose a new password</h1>
  @if (!$valid)
    <div class="alert alert-error">This reset link is invalid or has expired.</div>
    <p class="center"><a href="{{ route('password.forgot') }}">Request a new link</a></p>
  @else
    <form method="post" action="{{ route('password.reset.post') }}" class="form">
      @csrf
      <input type="hidden" name="email" value="{{ $email }}">
      <input type="hidden" name="token" value="{{ $token }}">
      <label>New password<input type="password" name="password" minlength="8" required></label>
      <label>Confirm password<input type="password" name="password_confirmation" minlength="8" required></label>
      <button class="btn btn-gold btn-block">Update password</button>
    </form>
  @endif
</div>
@endsection
