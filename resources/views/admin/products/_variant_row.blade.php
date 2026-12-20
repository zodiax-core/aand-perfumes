<div class="variant-row">
  <input type="hidden" name="variants[{{ $idx }}][id]" value="{{ (int)($v['id'] ?? 0) }}">
  <label>Size<input name="variants[{{ $idx }}][size_label]" value="{{ $v['size_label'] ?? '' }}" placeholder="50ml"></label>
  <label>Price<input type="number" step="1" min="0" name="variants[{{ $idx }}][price]" value="{{ $v['price'] ?? '' }}"></label>
  <label>Sale price<input type="number" step="1" min="0" name="variants[{{ $idx }}][sale_price]" value="{{ $v['sale_price'] ?? '' }}"></label>
  <label>Stock<input type="number" min="0" name="variants[{{ $idx }}][stock]" value="{{ $v['stock'] ?? 0 }}"></label>
  <label>Low at<input type="number" min="0" name="variants[{{ $idx }}][low_stock_threshold]" value="{{ $v['low_stock_threshold'] ?? 5 }}"></label>
  <label>SKU<input name="variants[{{ $idx }}][sku]" value="{{ $v['sku'] ?? '' }}" placeholder="auto"></label>
  <button type="button" class="btn btn-sm btn-danger rm-variant" title="Remove size" aria-label="Remove size">{!! icon('close', 14) !!}</button>
</div>
