@extends('layouts.app')

@section('content')
<div class="wrap auth">
  <h1 class="page-h">Create your account</h1>
  <form method="post" action="{{ route('register.post') }}" class="form">
    @csrf
    <label>Full name<input name="name" value="{{ old('name') }}" required></label>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Phone<input name="phone" value="{{ old('phone') }}" placeholder="03XXXXXXXXX"></label>
    <div class="two">
      <label>Password<input type="password" name="password" minlength="8" required></label>
      <label>Confirm password<input type="password" name="password_confirmation" minlength="8" required></label>
    </div>
    <button class="btn btn-gold btn-block">Create account</button>
  </form>
  <p class="center">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
</div>
@endsection
