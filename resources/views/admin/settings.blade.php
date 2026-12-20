@extends('layouts.admin')

@section('content')
<div class="order-cols">
  <form method="post" action="{{ route('admin.settings.save') }}" class="form-card form">
    @csrf
    <h3>Store settings</h3>
    <label>Tagline<input name="site_tagline" value="{{ $S['site_tagline'] ?? '' }}"></label>
    <label>Announcement bar text (leave empty to hide)<input name="announcement" value="{{ $S['announcement'] ?? '' }}"></label>
    <div class="two">
      <label>Contact email<input name="contact_email" value="{{ $S['contact_email'] ?? '' }}"></label>
      <label>Contact phone<input name="contact_phone" value="{{ $S['contact_phone'] ?? '' }}"></label>
    </div>
    <div class="two">
      <label>WhatsApp number (e.g. 923001234567)<input name="whatsapp" value="{{ $S['whatsapp'] ?? '' }}"></label>
      <label>Store address<input name="address" value="{{ $S['address'] ?? '' }}"></label>
    </div>
    <div class="two">
      <label>Shipping fee (Rs.)<input type="number" min="0" name="shipping_fee" value="{{ $S['shipping_fee'] ?? '' }}"></label>
      <label>Free shipping above (Rs.)<input type="number" min="0" name="free_shipping_min" value="{{ $S['free_shipping_min'] ?? '' }}"></label>
    </div>
    <label>Bank transfer details (shown at checkout)<textarea name="bank_details" rows="5">{{ $S['bank_details'] ?? '' }}</textarea></label>
    <div class="two">
      <label>Instagram URL<input name="instagram" value="{{ $S['instagram'] ?? '' }}"></label>
      <label>Facebook URL<input name="facebook" value="{{ $S['facebook'] ?? '' }}"></label>
    </div>
    <button class="btn btn-gold">Save settings</button>
  </form>
  <form method="post" action="{{ route('admin.settings.password') }}" class="form-card form">
    @csrf
    <h3>Change admin password</h3>
    <label>Current password<input type="password" name="current" required></label>
    <label>New password<input type="password" name="new" minlength="8" required></label>
    <label>Confirm new password<input type="password" name="new_confirmation" minlength="8" required></label>
    <button class="btn">Update password</button>
    <p class="muted">Site name and database details live in <code>.env</code>.</p>
  </form>
</div>
@endsection
