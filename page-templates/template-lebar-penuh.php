<?php
/**
 * Template Name: Lebar penuh
 *
 * Untuk halaman yang disusun sendiri dengan blok: isi selebar situs (1200px), tanpa sidebar dan ajakan mendaftar.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head', null, array( 'side' => false ) );
	?>
<div class="wrap entry entry-wide">
  <?php the_content(); ?>
</div>
	<?php
endwhile;
get_footer();
