@extends('layouts.app')

@section('content')
<div class="wrap auth">
  <h1 class="page-h">Welcome back</h1>
  <form method="post" action="{{ route('login.post') }}" class="form">
    @csrf
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
    <label>Password<input type="password" name="password" required></label>
    <button class="btn btn-gold btn-block">Log in</button>
    <p class="center"><a href="{{ route('password.forgot') }}">Forgot your password?</a></p>
  </form>
  <p class="center">New here? <a href="{{ route('register') }}">Create an account</a></p>
</div>
@endsection
