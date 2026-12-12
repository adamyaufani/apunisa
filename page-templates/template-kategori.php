<?php
/**
 * Template Name: Kabar per kategori
 *
 * Isi halaman, diikuti kabar dari kategori yang dipilih di kotak "Pengaturan templat".
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	apu_page_content();
	get_template_part( 'template-parts/posts-category', null, array( 'required' => true ) );
endwhile;
get_footer();
