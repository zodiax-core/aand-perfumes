<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login | {{ config('app.name') }}</title>
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500&family=Cormorant+Garamond:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="login-bg">
<form method="post" action="{{ route('admin.login.post') }}" class="login-card form">
  @csrf
  <div class="brand dark">{{ config('app.name') }}<small>Staff login</small></div>
  @include('partials.flash')
  <label>Email<input type="email" name="email" required autofocus></label>
  <label>Password<input type="password" name="password" required></label>
  <button class="btn btn-gold btn-block">Sign in</button>
  <p class="center"><a href="{{ route('home') }}">&larr; Back to store</a></p>
</form>
</body>
</html>
