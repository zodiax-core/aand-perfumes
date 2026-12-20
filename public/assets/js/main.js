(function ($) {
  var csrf = $('meta[name="csrf"]').attr('content');
  var base = (window.APP && window.APP.base) || '';

  function post(path, data) {
    data._token = csrf;
    return $.ajax({ url: base + path, method: 'POST', data: data, dataType: 'json', headers: { 'X-CSRF-TOKEN': csrf } });
  }
  function toast(msg) {
    $('.toast').remove();
    var t = $('<div class="toast"></div>').text(msg).appendTo('body');
    setTimeout(function () { t.fadeOut(250, function () { t.remove(); }); }, 2200);
  }
  window.aandToast = toast;
  function money(n) { return 'Rs. ' + Math.round(n).toLocaleString('en-US'); }

  // mobile menu
  $('#burger').on('click', function () { $('#main-nav').toggleClass('open'); });

  // filters: collapsed on small screens
  if (window.matchMedia('(max-width: 960px)').matches) $('#filter-box').removeAttr('open');

  // search bar
  $('#search-toggle').on('click', function () {
    var $b = $('#search-bar').prop('hidden', function (i, v) { return !v; });
    if (!$b.prop('hidden')) $b.find('input').trigger('focus');
  });
  $('#search-close').on('click', function () { $('#search-bar').prop('hidden', true); });
  if ($('#search-bar input').val()) $('#search-bar').prop('hidden', false);

  // hero slider
  var $slides = $('#hero .slide'), $dots = $('#hero .dots button'), idx = 0, timer;
  function show(i) {
    idx = (i + $slides.length) % $slides.length;
    $slides.removeClass('on').eq(idx).addClass('on');
    $dots.removeClass('on').eq(idx).addClass('on');
  }
  if ($slides.length > 1) {
    timer = setInterval(function () { show(idx + 1); }, 5500);
    $dots.on('click', function () { clearInterval(timer); show($(this).data('i')); });
  }

  // product page: variant + price + qty
  function refreshPrice() {
    var $r = $('input[name=variant]:checked');
    if (!$r.length) { $('#pdp-price').text('Currently unavailable'); $('#add-cart').prop('disabled', true); return; }
    var p = parseFloat($r.data('price')), reg = parseFloat($r.data('reg')), st = parseInt($r.data('stock'), 10);
    $('#pdp-price').html((p < reg ? '<s>' + money(reg) + '</s> ' : '') + money(p));
    var $n = $('#stock-note');
    $n.toggleClass('low', st <= 5).text(st <= 5 ? 'Only ' + st + ' left in stock' : 'In stock');
    $('#qty').attr('max', st);
    if (parseInt($('#qty').val(), 10) > st) $('#qty').val(st);
  }
  window.aandInitPage = function () {
    if ($('#sizes').length) { refreshPrice(); }
  };
  window.aandInitPage();
  $(document).on('change', 'input[name=variant]', refreshPrice);

  $(document).on('click', '.qty button', function () {
    var $i = $(this).siblings('input'), max = parseInt($i.attr('max'), 10) || 999;
    var v = Math.max(1, Math.min(max, (parseInt($i.val(), 10) || 1) + parseInt($(this).data('d'), 10)));
    $i.val(v).trigger('change');
  });

  $(document).on('click', '#add-cart', function () {
    var $b = $(this).prop('disabled', true);
    post('/ajax/cart', { action: 'add', variant_id: $('input[name=variant]:checked').val(), qty: $('#qty').val() })
      .done(function (r) {
        $('#cart-count').text(r.count);
        window.dispatchEvent(new CustomEvent('aand:cart-updated', { detail: { count: r.count } }));
        toast(r.msg);
      })
      .fail(function (x) { toast((x.responseJSON && x.responseJSON.msg) || 'Could not add to cart'); })
      .always(function () { $b.prop('disabled', false); });
  });

  // cart page
  function cartUpdate($row, qty) {
    post('/ajax/cart', { action: 'update', variant_id: $row.data('vid'), qty: qty })
      .done(function () { location.reload(); })
      .fail(function (x) { toast((x.responseJSON && x.responseJSON.msg) || 'Update failed'); setTimeout(function () { location.reload(); }, 900); });
  }
  $('.cart-row .cart-qty').on('change', function () { cartUpdate($(this).closest('.cart-row'), Math.max(1, parseInt($(this).val(), 10) || 1)); });
  $('.cart-row .rm').on('click', function () {
    var $row = $(this).closest('.cart-row');
    post('/ajax/cart', { action: 'remove', variant_id: $row.data('vid') }).done(function () { location.reload(); });
  });

  // wishlist
  $(document).on('click', '.wish', function (e) {
    e.preventDefault();
    var $b = $(this);
    post('/ajax/wishlist', { product_id: $b.data('id') })
      .done(function (r) { $('.wish[data-id="' + $b.data('id') + '"]').toggleClass('on', r.on); toast(r.msg); })
      .fail(function (x) {
        var r = x.responseJSON || {};
        toast(r.msg || 'Something went wrong');
        if (r.login) setTimeout(function () { location.href = base + '/login'; }, 1100);
      });
  });

  // checkout payment toggle
  $('input[name=payment_method]').on('change', function () { $('#bank-box').prop('hidden', this.value !== 'bank'); });

  // newsletter
  $('#news-form').on('submit', function (e) {
    e.preventDefault();
    post('/ajax/newsletter', { email: $(this).find('input').val() })
      .done(function (r) { $('#news-msg').text(r.msg); $('#news-form')[0].reset(); })
      .fail(function (x) { $('#news-msg').text((x.responseJSON && x.responseJSON.msg) || 'Error'); });
  });

  // confirm dialogs
  $(document).on('submit', 'form[data-confirm]', function (e) { if (!confirm($(this).data('confirm'))) e.preventDefault(); });
})(jQuery);
