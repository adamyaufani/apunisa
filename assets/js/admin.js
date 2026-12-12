jQuery(function ($) {
  $('.apu-media').each(function () {
    var box = $(this), input = box.find('input'), img = box.find('img'), nama = box.find('.apu-nama'), file = box.data('jenis') === 'file', frame;
    box.find('.apu-pick').on('click', function () {
      if (!frame) {
        frame = wp.media({ title: file ? 'Pilih berkas' : 'Pilih gambar', library: { type: file ? ['application', 'text'] : 'image' }, multiple: false });
        frame.on('select', function () {
          var a = frame.state().get('selection').first().toJSON();
          input.val(a.id);
          if (file) nama.text(a.filename);
          else img.attr('src', (a.sizes && a.sizes.medium ? a.sizes.medium : a).url).show();
        });
      }
      frame.open();
    });
    box.find('.apu-clear').on('click', function () { input.val(''); if (file) nama.text('Belum ada berkas'); else img.hide(); });
  });
});
