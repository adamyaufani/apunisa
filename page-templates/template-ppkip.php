<?php
/**
 * Template Name: PPKIP
 *
 * Isi halaman, banner kolaborasi, dan kabar dari kategori yang dipilih di kotak "Pengaturan templat".
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	apu_page_content();
	get_template_part( 'template-parts/home/ppkip', null, array( 'page' => true ) );
	get_template_part( 'template-parts/posts-category', null, array( 'title' => 'Kegiatan terbaru', 'limit' => 6, 'soft' => true ) );
endwhile;
get_footer();
