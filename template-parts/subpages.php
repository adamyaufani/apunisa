<?php
/**
 * Ringkasan subhalaman: judul dan Kutipan tiap halaman anak.
 */
defined( 'ABSPATH' ) || exit;
$kids = apu_children( get_the_ID() );
if ( ! $kids ) {
	return;
}
?>
<section class="wrap subpages" aria-label="Isi bagian ini">
  <ul>
    <?php foreach ( $kids as $k ) : ?>
    <li><a href="<?php echo esc_url( get_permalink( $k ) ); ?>"><h2><?php echo esc_html( get_the_title( $k ) ); ?></h2><?php if ( $k->post_excerpt && ! post_password_required( $k ) ) : ?><p><?php echo esc_html( get_the_excerpt( $k ) ); ?></p><?php endif; ?></a></li>
    <?php endforeach; ?>
  </ul>
</section>
