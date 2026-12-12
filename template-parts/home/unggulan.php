<?php
/**
 * Kenapa AP UNISA: satu keunggulan utama (angka besar) dan sampai empat poin pendukung. Poin tanpa judul dilewati.
 */
defined( 'ABSPATH' ) || exit;
if ( ! apu( 'unggulan_show' ) ) {
	return;
}
$main = apu_url( apu( 'unggulan_url' ) );
$tag  = $main ? 'a' : 'div';
?>
<section class="why" id="unggulan" aria-labelledby="unggulan-h">
  <div class="wrap">
    <h2 id="unggulan-h"><?php echo esc_html( apu( 'unggulan_judul' ) ); ?></h2>
    <div class="why-grid">
      <<?php echo $tag . ( $main ? ' href="' . esc_url( $main ) . '"' : '' ); // phpcs:ignore ?> class="why-main">
        <?php if ( apu( 'unggulan_angka' ) ) : ?><span class="big"><b><?php echo esc_html( apu( 'unggulan_angka' ) ); ?></b> <small><?php echo esc_html( apu( 'unggulan_satuan' ) ); ?></small></span><?php endif; ?>
        <h3><?php echo esc_html( apu( 'unggulan_utama' ) ); ?></h3>
        <p><?php echo esc_html( apu( 'unggulan_ket' ) ); ?></p>
      </<?php echo $tag; // phpcs:ignore ?>>
      <ul class="why-list">
        <?php
        for ( $i = 1; $i <= 4; $i++ ) :
          if ( ! apu( "unggulan_{$i}_judul" ) ) {
            continue;
          }
          $url = apu_url( apu( "unggulan_{$i}_url" ) );
          $tag = $url ? 'a' : 'div';
          ?>
        <li><<?php echo $tag . ( $url ? ' href="' . esc_url( $url ) . '"' : '' ); // phpcs:ignore ?> class="why-item"><span class="ico"><?php echo apu_icon( apu( "unggulan_{$i}_ikon" ) ); // phpcs:ignore ?></span><div><h3><?php echo esc_html( apu( "unggulan_{$i}_judul" ) ); ?></h3><p><?php echo esc_html( apu( "unggulan_{$i}_ket" ) ); ?></p></div></<?php echo $tag; // phpcs:ignore ?>></li>
        <?php endfor; ?>
      </ul>
    </div>
  </div>
</section>
