<?php
/**
 * Template Name: Pimpinan dan struktur
 *
 * Isi halaman, diikuti dosen yang punya jabatan. Jabatan berawalan "Ketua" tampil paling depan.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	apu_page_content();
	$people = array_filter( apu_dosen_list(), function ( $p ) {
		return apu_meta( 'jabatan', $p->ID );
	} );
	$head   = array_filter( $people, function ( $p ) {
		return 0 === stripos( apu_meta( 'jabatan', $p->ID ), 'ketua' );
	} );
	?>
<div class="wrap list-page">
  <?php if ( $people ) : ?>
  <h2 class="sr">Pimpinan dan koordinator</h2>
  <div class="lect">
    <?php
    global $post;
    foreach ( $head + $people as $post ) { // phpcs:ignore
      setup_postdata( $post );
      get_template_part( 'template-parts/card-dosen', null, array( 'info' => 'jabatan' ) );
    }
    wp_reset_postdata();
    ?>
  </div>
  <?php else : ?><p class="empty">Isi kolom Jabatan di data dosen agar tampil di sini.</p><?php endif; ?>
</div>
	<?php
endwhile;
get_footer();
