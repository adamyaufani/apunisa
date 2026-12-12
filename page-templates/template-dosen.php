<?php
/**
 * Template Name: Dosen
 *
 * Judul dan isi dari halaman, filter Dosen UNISA / Dosen Tamu, lalu semua dosen.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head', null, array( 'lead' => apu( 'dosen_isi' ) ) );
	?>
<?php apu_page_content(); ?>
<div class="wrap list-page">
  <?php get_template_part( 'template-parts/dosen-filter' ); ?>
  <?php $list = apu_dosen_list(); ?>
  <?php if ( $list ) : ?>
  <h2 class="sr">Daftar dosen</h2>
  <div class="lect">
    <?php
    global $post;
    foreach ( $list as $post ) { // phpcs:ignore
      setup_postdata( $post );
      get_template_part( 'template-parts/card-dosen', null, array( 'info' => 'semua' ) );
    }
    wp_reset_postdata();
    ?>
  </div>
  <?php else : ?><p class="empty">Data dosen belum diisi.</p><?php endif; ?>
</div>
	<?php
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
