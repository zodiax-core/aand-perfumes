@extends('layouts.admin')

@section('content')
<div class="table-wrap"><table class="table">
  <tr><th>Product</th><th>Customer</th><th>Rating</th><th>Review</th><th>Date</th><th>Status</th><th></th></tr>
  @forelse ($reviews as $r)
    <tr>
      <td>{{ $r->product->name ?? '' }}</td>
      <td>{{ $r->user->name ?? '' }}</td>
      <td class="stars">{!! stars($r->rating) !!}</td>
      <td>{{ $r->comment }}</td>
      <td>{{ $r->created_at?->format('d M Y') }}</td>
      <td>{!! $r->is_approved ? '<span class="badge st-delivered">Published</span>' : '<span class="badge st-pending">Pending</span>' !!}</td>
      <td class="actions">
        <form method="post" action="{{ route('admin.reviews.approve') }}">@csrf<input type="hidden" name="id" value="{{ $r->id }}"><button class="btn btn-sm">{{ $r->is_approved ? 'Unpublish' : 'Approve' }}</button></form>
        <form method="post" action="{{ route('admin.reviews.delete') }}" data-confirm="Delete this review?">@csrf<input type="hidden" name="id" value="{{ $r->id }}"><button class="btn btn-sm btn-danger">Delete</button></form>
      </td>
    </tr>
  @empty
    <tr><td colspan="7" class="muted">No reviews yet.</td></tr>
  @endforelse
</table></div>
@endsection
