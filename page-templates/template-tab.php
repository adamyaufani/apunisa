<?php
/**
 * Template Name: Tab (isi dibagi per judul H2)
 *
 * Setiap judul H2 di editor menjadi satu tab. Cocok untuk kurikulum per semester. Tanpa JavaScript semua bagian tampil berurutan.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	$parts = preg_split( '/(?=<h2\b)/i', apply_filters( 'the_content', get_the_content() ) );
	$parts = is_array( $parts ) ? $parts : array();
	$intro = isset( $parts[0] ) && 0 === stripos( ltrim( $parts[0] ), '<h2' ) ? '' : (string) array_shift( $parts );
	if ( ! $parts ) {
		apu_page_content( true );
	} else {
		echo '<div class="wrap entry entry-wide">' . $intro . '<div class="tabs">'; // phpcs:ignore
		foreach ( $parts as $p ) {
			echo '<section class="tab">' . $p . '</section>'; // phpcs:ignore
		}
		echo '</div></div>';
	}
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
