<?php
/**
 * Template Name: Akademik
 *
 * Isi halaman, ringkasan subhalaman, jalur kuliah, prospek lulusan, lalu fakta dalam angka.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	apu_page_content();
	get_template_part( 'template-parts/subpages' );
	get_template_part( 'template-parts/home/jalur', null, array( 'page' => true ) );
	get_template_part( 'template-parts/home/karier', null, array( 'page' => true ) );
	get_template_part( 'template-parts/home/fakta', null, array( 'page' => true ) );
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
