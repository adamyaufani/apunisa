<?php
defined( 'ABSPATH' ) || exit;
if ( ! apu( 'layanan_show' ) ) {
	return;
}
?>
<section class="soft services" id="layanan" aria-labelledby="layanan-h">
  <div class="wrap">
    <div class="center-head">
      <?php apu_kicker( apu( 'layanan_kicker' ) ); ?>
      <h2 id="layanan-h"><?php echo esc_html( apu( 'layanan_judul' ) ); ?></h2>
    </div>
    <div class="svc">
      <?php
      for ( $i = 1; $i <= 4; $i++ ) :
        if ( ! apu( "layanan_{$i}_nama" ) || ! apu( "layanan_{$i}_url" ) ) {
          continue;
        }
        ?>
      <a href="<?php echo esc_url( apu_url( apu( "layanan_{$i}_url" ) ) ); ?>"><?php echo apu_image( "layanan_{$i}_foto", array( 'alt' => '', 'sizes' => '(max-width: 520px) 100vw, (max-width: 980px) 50vw, 285px' ), 'medium_large' ); // phpcs:ignore ?><small><?php echo esc_html( apu( "layanan_{$i}_untuk" ) ); ?></small><b><?php echo esc_html( apu( "layanan_{$i}_nama" ) ); ?> <?php echo apu_icon( 'panah' ); // phpcs:ignore ?></b></a>
      <?php endfor; ?>
    </div>
  </div>
</section>
