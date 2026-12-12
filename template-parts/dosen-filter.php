<?php
/**
 * Filter daftar dosen: "Dosen UNISA" lalu tiap subhalaman Dosen (misalnya Dosen Tamu). Berupa tautan, jadi tiap pilihan punya alamat sendiri.
 */
defined( 'ABSPATH' ) || exit;
$root = apu_page_id( 'dosen' );
$kids = apu_children( $root );
if ( ! $kids ) {
	return;
}
$now = get_queried_object_id();
?>
<ul class="chips" aria-label="Filter dosen">
  <li><a href="<?php echo esc_url( get_permalink( $root ) ); ?>"<?php echo $now === (int) $root ? ' aria-current="page"' : ''; ?>>Dosen UNISA</a></li>
  <?php foreach ( $kids as $k ) : ?>
  <li><a href="<?php echo esc_url( get_permalink( $k ) ); ?>"<?php echo $now === $k->ID ? ' aria-current="page"' : ''; ?>><?php echo esc_html( get_the_title( $k ) ); ?></a></li>
  <?php endforeach; ?>
</ul>
