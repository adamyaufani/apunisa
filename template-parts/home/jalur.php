<?php
defined( 'ABSPATH' ) || exit;
if ( ! apu( 'jalur_show' ) && empty( $args['page'] ) ) {
	return;
}
?>
<section class="sec soft" id="jalur">
  <div class="wrap">
    <div class="center-head">
      <?php apu_kicker( apu( 'jalur_kicker' ) ); ?>
      <h2><?php echo esc_html( apu( 'jalur_judul' ) ); ?></h2>
      <p><?php echo esc_html( apu( 'jalur_isi' ) ); ?></p>
    </div>
    <div class="paths">
      <?php foreach ( array( 1, 2 ) as $i ) : ?>
      <div class="path<?php echo 2 === $i ? ' feature' : ''; ?> fade">
        <?php if ( apu( "jalur_{$i}_tag" ) ) : ?><span class="tag"><?php echo esc_html( apu( "jalur_{$i}_tag" ) ); ?></span><?php endif; ?>
        <h3><?php echo esc_html( apu( "jalur_{$i}_judul" ) ); ?></h3>
        <p><?php echo esc_html( apu( "jalur_{$i}_ket" ) ); ?></p>
        <ul><?php foreach ( apu_lines( apu( "jalur_{$i}_poin" ) ) as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
        <?php apu_button( apu( "jalur_{$i}_tombol" ), apu( "jalur_{$i}_url" ) ? apu( "jalur_{$i}_url" ) : apu_daftar_url(), 2 === $i ? 'btn-primary' : 'btn-line' ); ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
