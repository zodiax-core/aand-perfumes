@extends('layouts.admin')

@section('content')
<div class="order-cols">
  <div class="table-wrap"><table class="table">
    <tr><th>Preview</th><th>Title</th><th>Link</th><th>Order</th><th>Status</th><th></th></tr>
    @foreach ($banners as $b)
      <tr>
        <td><div style="width:80px;height:40px;border-radius:6px;background:{{ $b->bg_color }} {{ $b->image ? 'url(' . asset('uploads/' . $b->image) . ') center/cover' : '' }}"></div></td>
        <td><strong>{{ $b->title }}</strong><br><small class="muted">{{ $b->subtitle }}</small></td>
        <td>{{ $b->link }}</td>
        <td>{{ $b->sort_order }}</td>
        <td>{!! $b->is_active ? '<span class="badge st-delivered">Live</span>' : '<span class="badge st-cancelled">Off</span>' !!}</td>
        <td class="actions">
          <a class="btn btn-sm btn-ghost" href="{{ route('admin.banners.index', ['edit' => $b->id]) }}">Edit</a>
          <form method="post" action="{{ route('admin.banners.delete') }}" data-confirm="Delete this banner?">
            @csrf<input type="hidden" name="id" value="{{ $b->id }}"><button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
  </table></div>
  <form method="post" action="{{ route('admin.banners.save') }}" enctype="multipart/form-data" class="form-card form">
    @csrf
    <input type="hidden" name="id" value="{{ $edit->id ?? 0 }}">
    <h3>{{ $edit ? 'Edit banner' : 'Add banner' }}</h3>
    <label>Title *<input name="title" value="{{ $edit->title ?? '' }}" required></label>
    <label>Subtitle<input name="subtitle" value="{{ $edit->subtitle ?? '' }}"></label>
    <div class="two">
      <label>Button text<input name="button_text" value="{{ $edit->button_text ?? '' }}"></label>
      <label>Link (e.g. shop?cat=men)<input name="link" value="{{ $edit->link ?? '' }}"></label>
    </div>
    <div class="two">
      <label>Fallback colour<input type="color" name="bg_color" value="{{ $edit->bg_color ?? '#1f2d27' }}"></label>
      <label>Sort order<input type="number" name="sort_order" value="{{ $edit->sort_order ?? 0 }}"></label>
    </div>
    <h4 class="mt">Hero image</h4>
    <label class="dropzone" id="dropzone" for="image-input">
      <img id="img-prev" class="dz-img wide" alt="" src="{{ !empty($edit?->image) ? asset('uploads/' . $edit->image) : '' }}" {{ empty($edit?->image) ? 'hidden' : '' }}>
      <span class="dz-empty" {{ !empty($edit?->image) ? 'hidden' : '' }}>{!! icon('upload', 28) !!}<b>Click to upload</b><small>or drag and drop</small></span>
      <span class="dz-change" {{ empty($edit?->image) ? 'hidden' : '' }}>Change image</span>
    </label>
    <input type="file" id="image-input" name="image" accept="image/jpeg,image/png,image/webp" data-preview="#img-prev" hidden>
    @if (!empty($edit?->image))<div class="check"><label><input type="checkbox" name="remove_image"> Remove current image</label></div>@endif
    <p class="muted">Wide image, about 1920 x 800 px, JPG/PNG/WebP, up to 4 MB. Keep the left side calm because the title sits there.</p>
    <div class="check"><label><input type="checkbox" name="is_active" {{ (!$edit || $edit->is_active) ? 'checked' : '' }}> Show on home page</label></div>
    <button class="btn btn-gold">{{ $edit ? 'Update' : 'Add banner' }}</button>
    @if ($edit)<a class="btn btn-ghost" href="{{ route('admin.banners.index') }}">Cancel</a>@endif
  </form>
</div>
@endsection
