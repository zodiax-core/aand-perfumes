@extends('layouts.app')

@section('content')
<div class="wrap narrow">
  <h1 class="page-h">{!! $page->title !!}</h1>
  <div class="prose">{!! $page->content !!}</div>
  @if ($page->slug === 'contact-us')
    <div class="box">
      <p><strong>Email:</strong> {{ setting('contact_email') }} &nbsp; <strong>Phone:</strong> {{ setting('contact_phone') }}<br><strong>Address:</strong> {{ setting('address') }}</p>
    </div>
    @if (session('sent'))
      <div class="alert alert-success">Thanks! Your message has been sent.</div>
    @else
      <form method="post" action="{{ route('contact.submit') }}" class="form">
        @csrf
        <div class="two">
          <label>Name *<input name="name" value="{{ old('name') }}" required></label>
          <label>Phone<input name="phone" value="{{ old('phone') }}"></label>
        </div>
        <label>Email *<input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>Message *<textarea name="message" rows="5" required>{{ old('message') }}</textarea></label>
        <button class="btn btn-gold">Send message</button>
      </form>
    @endif
  @endif
</div>
@endsection
