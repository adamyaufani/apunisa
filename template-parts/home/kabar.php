<?php
/**
 * Empat tulisan terbaru. Tulisan yang ditandai "Lekatkan ke atas" menjadi kabar utama.
 */
defined( 'ABSPATH' ) || exit;
if ( ! apu( 'kabar_show' ) ) {
	return;
}
$sticky = array_filter( (array) get_option( 'sticky_posts' ) );
$base   = array( 'post_status' => 'publish', 'has_password' => false, 'no_found_rows' => true, 'ignore_sticky_posts' => true );
$lead   = $sticky ? get_posts( array( 'post__in' => $sticky, 'posts_per_page' => 1 ) + $base ) : array();
$posts4 = array_merge( $lead, get_posts( array( 'post__not_in' => wp_list_pluck( $lead, 'ID' ), 'posts_per_page' => 4 - count( $lead ) ) + $base ) );
if ( ! $posts4 ) {
	return;
}
global $post;
?>
<section class="sec" id="kabar">
  <div class="wrap">
    <div class="row-head">
      <div><?php apu_kicker( apu( 'kabar_kicker' ) ); ?><h2><?php echo esc_html( apu( 'kabar_judul' ) ); ?></h2></div>
      <a class="link" href="<?php echo esc_url( apu_news_url() ); ?>">Semua kabar</a>
    </div>
    <div class="highlight">
      <?php $post = array_shift( $posts4 ); setup_postdata( $post ); // phpcs:ignore ?>
      <a class="lead-news photo fade" href="<?php the_permalink(); ?>">
        <?php the_post_thumbnail( 'large', array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 860px) 100vw, 660px' ) ); ?>
        <div class="lead-txt"><?php apu_post_meta(); ?><h3><?php echo esc_html( get_the_title() ); ?></h3></div>
      </a>
      <?php if ( $posts4 ) : ?>
      <ul class="side">
        <?php foreach ( $posts4 as $post ) : setup_postdata( $post ); // phpcs:ignore ?>
        <li><a href="<?php the_permalink(); ?>"><div class="photo"><?php the_post_thumbnail( 'medium', array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '140px' ) ); ?></div><div><?php apu_post_meta(); ?><h3><?php echo esc_html( get_the_title() ); ?></h3></div></a></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; wp_reset_postdata(); ?>
    </div>
  </div>
</section>
