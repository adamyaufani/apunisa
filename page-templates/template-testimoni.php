<?php
/**
 * Template Name: Testimoni
 *
 * Isi halaman, diikuti semua testimoni alumni.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	apu_page_content();
	$quotes = apu_items( 'apu_testimoni' )->posts;
	?>
<div class="wrap list-page">
  <?php if ( $quotes ) : ?><?php get_template_part( 'template-parts/quotes', null, array( 'items' => $quotes ) ); ?><?php else : ?><p class="empty">Testimoni belum diisi.</p><?php endif; ?>
</div>
	<?php
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
