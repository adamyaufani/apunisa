<?php
defined( 'ABSPATH' ) || exit;
if ( ! apu( 'ppkip_show' ) && empty( $args['page'] ) ) {
	return;
}
?>
<section class="sec" id="ppkip">
  <div class="wrap">
    <div class="collab-card dark">
      <div>
        <?php apu_kicker( apu( 'ppkip_kicker' ) ); ?>
        <h2><?php echo esc_html( apu( 'ppkip_judul' ) ); ?></h2>
        <p><?php echo esc_html( apu( 'ppkip_isi' ) ); ?></p>
      </div>
      <div class="actions">
        <?php apu_button( apu( 'ppkip_tombol_1' ), apu( 'ppkip_url_1' ) ? apu( 'ppkip_url_1' ) : apu_wa_url() ); ?>
        <?php apu_button( apu( 'ppkip_tombol_2' ), apu( 'ppkip_url_2' ), 'btn-white' ); ?>
      </div>
    </div>
  </div>
</section>
