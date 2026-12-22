<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$cat = apu_category();
	?>
<article <?php post_class( 'article' ); ?>>
  <header class="wrap article-head">
    <ul class="meta post-meta">
      <?php if ( $cat ) : ?><li><?php echo apu_icon( 'folder' ); // phpcs:ignore ?><a href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><b><?php echo esc_html( $cat->name ); ?></b></a></li><?php endif; ?>
      <li><?php echo apu_icon( 'kalender' ); // phpcs:ignore ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></li>
      <li><?php echo apu_icon( 'penulis' ); // phpcs:ignore ?><span><span class="sr">Penulis: </span><?php echo esc_html( apu_author_name() ); ?></span></li>
    </ul>
    <h1><?php echo esc_html( get_the_title() ); ?></h1>
  </header>
  <?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
  <figure class="wrap article-photo"><?php the_post_thumbnail( '1536x1536', array( 'loading' => false, 'fetchpriority' => 'high', 'sizes' => '(max-width: 1000px) 100vw, 960px' ) ); ?><?php if ( get_the_post_thumbnail_caption() ) : ?><figcaption><?php echo wp_kses_post( get_the_post_thumbnail_caption() ); ?></figcaption><?php endif; ?></figure>
  <?php endif; ?>
  <div class="wrap entry">
    <?php
    the_content();
    wp_link_pages( array( 'before' => '<nav class="page-links" aria-label="Halaman tulisan">Halaman: ', 'after' => '</nav>' ) );
    ?>
  </div>
  <?php if ( ! post_password_required() ) : ?>
  <div class="wrap entry-foot">
    <?php the_tags( '<p class="meta">Tag: ', ', ', '</p>' ); ?>
    <?php get_template_part( 'template-parts/share' ); ?>
  </div>
  <?php endif; ?>
  <?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
</article>
	<?php
	$related = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'has_password' => false, 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	if ( $related->have_posts() ) :
		?>
<section class="sec soft">
  <div class="wrap">
    <div class="row-head"><h2>Kabar lainnya</h2><a class="link" href="<?php echo esc_url( apu_news_url() ); ?>">Semua kabar</a></div>
    <ul class="cards">
      <?php
      while ( $related->have_posts() ) {
        $related->the_post();
        get_template_part( 'template-parts/card-post' );
      }
      wp_reset_postdata();
      ?>
    </ul>
  </div>
</section>
		<?php
	endif;
endwhile;
get_footer();
