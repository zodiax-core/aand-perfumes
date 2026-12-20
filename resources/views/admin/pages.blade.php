@extends('layouts.admin')

@section('content')
<div class="order-cols">
  <form method="post" action="{{ route('admin.pages.save') }}" class="form-card form">
    @csrf
    @if ($edit)
      <input type="hidden" name="id" value="{{ $edit->id }}">
      <h3>Edit: {{ $edit->slug }}</h3>
      <label>Title<input name="title" value="{{ $edit->title }}" required></label>
      <label>Content (HTML allowed)<textarea name="content" rows="16" style="font-family:monospace">{{ $edit->content }}</textarea></label>
      <button class="btn btn-gold">Save page</button>
      <a target="_blank" class="btn btn-ghost" href="{{ route('page.show', $edit->slug) }}">View page</a>
    @else
      <p class="muted">Choose a page on the right to edit its content.</p>
    @endif
  </form>
  <div class="form-card">
    <h3>Pages</h3>
    @foreach ($pages as $r)
      <p><a href="{{ route('admin.pages.index', ['edit' => $r->id]) }}">{{ html_entity_decode(strip_tags($r->title)) }}</a> <small class="muted">/{{ $r->slug }}</small></p>
    @endforeach
  </div>
</div>
@endsection
