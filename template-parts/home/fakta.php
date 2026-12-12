<?php
defined( 'ABSPATH' ) || exit;
if ( ! apu( 'fakta_show' ) && empty( $args['page'] ) ) {
	return;
}
?>
<section class="facts" id="fakta" aria-labelledby="fakta-h">
  <div class="wrap">
    <h2 id="fakta-h"><?php echo esc_html( apu( 'fakta_judul' ) ); ?></h2>
    <ul>
      <?php
      for ( $i = 1; $i <= 4; $i++ ) :
        $num = (int) apu( "fakta_{$i}_num" );
        if ( ! $num ) {
          continue;
        }
        ?>
      <li><span class="num" aria-hidden="true" data-count="<?php echo (int) $num; ?>"><?php echo (int) $num; ?></span><b><span class="sr"><?php echo (int) $num; ?> </span><?php echo esc_html( apu( "fakta_{$i}_label" ) ); ?></b><p><?php echo esc_html( apu( "fakta_{$i}_ket" ) ); ?></p></li>
      <?php endfor; ?>
    </ul>
  </div>
</section>
