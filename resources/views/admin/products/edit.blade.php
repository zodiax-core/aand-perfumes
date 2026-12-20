@extends('layouts.admin')

@section('content')
@php
  $p = $product;
  $vRows = old('variants') ?? ($variants->isNotEmpty()
    ? $variants->map(fn($v) => $v->toArray())->all()
    : [['id' => 0, 'size_label' => '50ml', 'price' => '', 'sale_price' => '', 'stock' => 0, 'low_stock_threshold' => 5, 'sku' => '']]);
@endphp
<form method="post" action="{{ route('admin.products.save') }}" enctype="multipart/form-data">
  @csrf
  <input type="hidden" name="id" value="{{ $id }}">
  <div class="order-cols">
    <div>
      <div class="form-card form">
        <h3>Product details</h3>
        <label>Name *<input name="name" value="{{ old('name', $p->name ?? '') }}" required></label>
        <label>Short description<input name="short_desc" value="{{ old('short_desc', $p->short_desc ?? '') }}" maxlength="250"></label>
        <label>Full description<textarea name="description" rows="5">{{ old('description', $p->description ?? '') }}</textarea></label>
        <div class="three">
          <label>Top notes<input name="notes_top" value="{{ old('notes_top', $p->notes_top ?? '') }}"></label>
          <label>Heart notes<input name="notes_heart" value="{{ old('notes_heart', $p->notes_heart ?? '') }}"></label>
          <label>Base notes<input name="notes_base" value="{{ old('notes_base', $p->notes_base ?? '') }}"></label>
        </div>
      </div>
      <div class="form-card form">
        <h3>Sizes, pricing &amp; stock</h3>
        <div id="variants">
          @foreach (array_values($vRows) as $i => $v)
            @include('admin.products._variant_row', ['idx' => $i, 'v' => $v])
          @endforeach
        </div>
        <button type="button" class="btn btn-sm btn-ghost" id="add-variant">+ Add size</button>
        <p class="muted">Changing stock here is recorded in the inventory log. For restocks, use the Inventory page.</p>
      </div>
    </div>
    <div>
      <div class="form-card form">
        <h3>Organisation</h3>
        <label>Category
          <select name="category_id">
            <option value="">None</option>
            @foreach ($cats as $c)
              <option value="{{ $c->id }}" {{ (int)old('category_id', $p->category_id ?? 0) === (int)$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
          </select>
        </label>
        <label>For
          <select name="gender">
            @foreach (['unisex' => 'Unisex', 'men' => 'Men', 'women' => 'Women'] as $k => $l)
              <option value="{{ $k }}" {{ old('gender', $p->gender ?? 'unisex') === $k ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
          </select>
        </label>
        <div class="check">
          <label><input type="checkbox" name="is_active" {{ old('is_active', $p ? $p->is_active : true) ? 'checked' : '' }}> Visible in store</label>
          <label><input type="checkbox" name="is_featured" {{ old('is_featured', $p->is_featured ?? false) ? 'checked' : '' }}> Featured</label>
          <label><input type="checkbox" name="is_new" {{ old('is_new', $p ? $p->is_new : true) ? 'checked' : '' }}> New arrival</label>
        </div>
      </div>
      <div class="form-card form">
        <h3>Product photo</h3>
        <label class="dropzone" id="dropzone" for="image-input">
          <img id="img-prev" class="dz-img" alt="" src="{{ !empty($p?->image) ? asset('uploads/' . $p->image) : '' }}" {{ empty($p?->image) ? 'hidden' : '' }}>
          <span class="dz-empty" {{ !empty($p?->image) ? 'hidden' : '' }}>{!! icon('upload', 28) !!}<b>Click to upload</b><small>or drag and drop a photo here</small></span>
          <span class="dz-change" {{ empty($p?->image) ? 'hidden' : '' }}>Change photo</span>
        </label>
        <input type="file" id="image-input" name="image" accept="image/jpeg,image/png,image/webp" data-preview="#img-prev" hidden>
        @if (!empty($p?->image))
          <div class="check"><label><input type="checkbox" name="remove_image"> Remove current photo</label></div>
        @endif
        <p class="muted">JPG, PNG or WebP, up to 4 MB. Best: portrait 4:5 (for example 1200 x 1500 px) on a plain light background.</p>
      </div>
      <button class="btn btn-gold btn-block">Save product</button>
      <p class="center"><a href="{{ route('admin.products.index') }}">&larr; Back to products</a></p>
    </div>
  </div>
</form>
<template id="variant-tpl">@include('admin.products._variant_row', ['idx' => '__IDX__', 'v' => []])</template>
@endsection
