<?php
/**
 * Kabar dari kategori yang dipilih di kotak "Pengaturan templat" halaman.
 */
defined( 'ABSPATH' ) || exit;
$cat = get_category_by_slug( (string) apu_meta( 'kategori' ) );
$q   = $cat ? new WP_Query( array( 'cat' => $cat->term_id, 'post_status' => 'publish', 'has_password' => false, 'posts_per_page' => $args['limit'] ?? 12, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) ) : null;
if ( ! $q || ! $q->have_posts() ) {
	if ( ! empty( $args['required'] ) ) {
		echo '<div class="wrap list-page"><p class="empty">Belum ada tulisan di sini.</p></div>';
	}
	return;
}
?>
<section class="sec<?php echo empty( $args['soft'] ) ? '' : ' soft'; ?>">
  <div class="wrap">
    <div class="row-head"><h2><?php echo esc_html( $args['title'] ?? 'Kabar terbaru' ); ?></h2><a class="link" href="<?php echo esc_url( get_category_link( $cat ) ); ?>">Semua kabar <?php echo esc_html( mb_strtolower( $cat->name ) ); ?></a></div>
    <ul class="cards">
      <?php
      while ( $q->have_posts() ) {
        $q->the_post();
        get_template_part( 'template-parts/card-post' );
      }
      wp_reset_postdata();
      ?>
    </ul>
  </div>
</section>
