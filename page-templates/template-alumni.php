<?php
/**
 * Template Name: Alumni dan karier
 *
 * Isi halaman, prospek lulusan, semua testimoni alumni, dan logo mitra.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	apu_page_content();
	get_template_part( 'template-parts/home/karier', null, array( 'page' => true ) );
	get_template_part( 'template-parts/home/alumni', null, array( 'page' => true ) );
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
