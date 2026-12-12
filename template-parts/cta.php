<?php
defined( 'ABSPATH' ) || exit;
apu_page_end();
if ( ! apu( 'cta_show' ) ) {
	return;
}
?>
<section class="cta">
  <div class="wrap">
    <div>
      <h2><?php echo esc_html( apu( 'cta_judul' ) ); ?></h2>
      <p><?php echo esc_html( apu( 'cta_isi' ) ); ?></p>
    </div>
    <div class="actions">
      <?php is_page_template( 'page-templates/template-daftar.php' ) ? apu_button( apu( 'pmb_tombol' ), apu( 'pmb_url' ) ) : apu_button( apu( 'pmb_label' ), apu_daftar_url() ); ?>
      <?php apu_button( apu( 'cta_wa' ), apu_wa_url(), 'btn-white' ); ?>
      <?php if ( apu( 'wa' ) ) : ?><p class="wa">WhatsApp prodi: <b><?php echo esc_html( apu( 'wa' ) ); ?></b></p><?php endif; ?>
    </div>
  </div>
</section>
