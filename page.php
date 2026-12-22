<?php
/**
 * Halaman biasa. Bila punya subhalaman, ringkasannya tampil di bawah isi.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	if ( has_post_thumbnail() && ! post_password_required() ) :
		?>
<figure class="wrap article-photo"><?php the_post_thumbnail( '1536x1536', array( 'sizes' => '(max-width: 1000px) 100vw, 960px' ) ); ?></figure>
		<?php
	endif;
	apu_page_content( ! apu_children( get_the_ID() ) );
	get_template_part( 'template-parts/subpages' );
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
