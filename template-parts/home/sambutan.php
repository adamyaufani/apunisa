<?php
defined( 'ABSPATH' ) || exit;
if ( ! apu( 'sambutan_show' ) && empty( $args['page'] ) ) {
	return;
}
?>
<section class="sec dark" id="sambutan" aria-labelledby="sambutan-h">
  <div class="wrap greet">
    <figure class="photo"><?php echo apu_image( 'sambutan_foto', array( 'alt' => trim( apu( 'sambutan_nama' ) . ', ' . apu( 'sambutan_jabatan' ), ', ' ) ) ); // phpcs:ignore ?></figure>
    <div>
      <?php apu_kicker( apu( 'sambutan_kicker' ) ); ?>
      <h2 id="sambutan-h"><?php echo esc_html( apu( 'sambutan_judul' ) ); ?></h2>
      <div class="body"><?php echo wp_kses_post( wpautop( apu( 'sambutan_isi' ) ) ); ?></div>
      <div class="sign"><b><?php echo esc_html( apu( 'sambutan_nama' ) ); ?></b><span><?php echo esc_html( apu( 'sambutan_jabatan' ) ); ?></span></div>
    </div>
  </div>
</section>
