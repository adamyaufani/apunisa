<?php
/**
 * Template Name: Profil prodi
 *
 * Isi halaman, ringkasan subhalaman, profil, sekapur sirih, lalu fakta dalam angka.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	apu_page_content();
	get_template_part( 'template-parts/subpages' );
	get_template_part( 'template-parts/home/profil', null, array( 'page' => true ) );
	get_template_part( 'template-parts/home/sambutan', null, array( 'page' => true ) );
	get_template_part( 'template-parts/home/fakta', null, array( 'page' => true ) );
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
