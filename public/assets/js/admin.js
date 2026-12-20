(function ($) {
  $('#menu-btn').on('click', function () { $('#sidebar').toggleClass('open'); });
  $(document).on('submit', 'form[data-confirm]', function (e) { if (!confirm($(this).data('confirm'))) e.preventDefault(); });

  // product form: add / remove variant rows
  var $list = $('#variants');
  if ($list.length) {
    $('#add-variant').on('click', function () {
      var tpl = $('#variant-tpl').html().replace(/__IDX__/g, Date.now());
      $list.append(tpl);
    });
    $list.on('click', '.rm-variant', function () { $(this).closest('.variant-row').remove(); });
  }
  // image upload: preview + drag and drop
  var $dz = $('#dropzone'), $in = $('#image-input');
  function showFile(f) {
    if (!f) return;
    if (!/^image\/(jpeg|png|webp)$/.test(f.type)) { alert('Please choose a JPG, PNG or WebP image.'); $in.val(''); return; }
    if (f.size > 4 * 1024 * 1024) { alert('That image is larger than 4 MB.'); $in.val(''); return; }
    $('#img-prev').attr('src', URL.createObjectURL(f)).prop('hidden', false);
    $dz.find('.dz-empty').prop('hidden', true);
    $dz.find('.dz-change').prop('hidden', false);
  }
  $in.on('change', function () { showFile(this.files[0]); });
  $dz.on('dragover dragenter', function (e) { e.preventDefault(); $dz.addClass('drag'); })
     .on('dragleave drop', function (e) { e.preventDefault(); $dz.removeClass('drag'); })
     .on('drop', function (e) {
       var files = e.originalEvent.dataTransfer.files;
       if (files && files.length) { $in[0].files = files; showFile(files[0]); }
     });
})(jQuery);
