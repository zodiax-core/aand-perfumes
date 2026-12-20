@extends('layouts.account')

@section('account_content')
<h1 class="page-h" style="margin-top:0">Profile</h1>
<form method="post" action="{{ route('account.profile.update') }}" class="form">
  @csrf
  <label>Full name<input name="name" value="{{ $user->name }}" required></label>
  <div class="two">
    <label>Email<input type="email" name="email" value="{{ $user->email }}" required></label>
    <label>Phone<input name="phone" value="{{ $user->phone }}"></label>
  </div>
  <button class="btn">Save profile</button>
</form>

<h3 style="margin-top:34px">Change password</h3>
<form method="post" action="{{ route('account.password.update') }}" class="form">
  @csrf
  <label>Current password<input type="password" name="current" required></label>
  <div class="two">
    <label>New password<input type="password" name="new" minlength="8" required></label>
    <label>Confirm new password<input type="password" name="new_confirmation" minlength="8" required></label>
  </div>
  <button class="btn">Update password</button>
</form>
@endsection
