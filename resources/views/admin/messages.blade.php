@extends('layouts.admin')

@section('content')
<p class="muted">Newsletter subscribers: <strong>{{ $subs }}</strong> &middot; <a href="{{ route('admin.reports.index', ['export' => 'subscribers']) }}">Download CSV</a></p>
@forelse ($messages as $m)
  <div class="form-card" style="{{ $m->is_read ? 'opacity:.75' : 'border-left:4px solid var(--gold)' }}">
    <strong>{{ $m->name }}</strong> &lt;<a href="mailto:{{ $m->email }}">{{ $m->email }}</a>&gt; {{ $m->phone }} <small class="muted">&middot; {{ $m->created_at?->format('d M Y, h:i A') }}</small>
    <p class="pre-wrap">{{ $m->message }}</p>
    <form method="post" action="{{ route('admin.messages.read') }}" style="display:inline">@csrf<input type="hidden" name="id" value="{{ $m->id }}"><button class="btn btn-sm btn-ghost">{{ $m->is_read ? 'Mark unread' : 'Mark read' }}</button></form>
    <form method="post" action="{{ route('admin.messages.delete') }}" style="display:inline" data-confirm="Delete this message?">@csrf<input type="hidden" name="id" value="{{ $m->id }}"><button class="btn btn-sm btn-danger">Delete</button></form>
  </div>
@empty
  <p class="muted">No messages yet.</p>
@endforelse
@endsection
