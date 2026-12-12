<?php
/**
 * Template Name: Publikasi
 *
 * Judul dan isi dari halaman, diikuti semua publikasi, 20 per halaman.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head', null, array( 'lead' => apu( 'publikasi_isi' ) ) );
	?>
<?php apu_page_content(); ?>
<div class="wrap list-page">
  <?php
  $paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
  $q     = apu_items( 'apu_publikasi', 20, array( 'paged' => $paged, 'no_found_rows' => false ) + apu_pub_order() );
  ?>
  <?php if ( $q->have_posts() ) : ?>
  <h2 class="sr">Daftar publikasi</h2>
  <ul class="pubs">
    <?php
    while ( $q->have_posts() ) {
      $q->the_post();
      get_template_part( 'template-parts/card-publikasi' );
    }
    wp_reset_postdata();
    ?>
  </ul>
    <?php $links = paginate_links( array( 'total' => $q->max_num_pages, 'current' => $paged, 'prev_text' => 'Sebelumnya', 'next_text' => 'Berikutnya', 'mid_size' => 1 ) ); ?>
    <?php if ( $links ) : ?><nav class="navigation" aria-label="Halaman publikasi"><div class="nav-links"><?php echo $links; // phpcs:ignore ?></div></nav><?php endif; ?>
  <?php else : ?><p class="empty">Data publikasi belum diisi.</p><?php endif; ?>
</div>
	<?php
endwhile;
get_footer();
