<?php
/**
 * Template Name: Event
 *
 * Isi halaman, diikuti event yang akan datang, lalu yang sudah selesai (10 per halaman). Datanya dari menu Event.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	$next  = 1 === $paged ? apu_event_query( 'datang' )->posts : array();
	$past  = apu_event_query( 'selesai', 10, $paged );
	get_template_part( 'template-parts/page-head' );
	apu_page_content();
	?>
<div class="wrap list-page">
  <?php if ( 1 === $paged ) : ?>
  <section>
    <h2 class="events-h">Akan datang</h2>
    <?php if ( $next ) : ?><?php get_template_part( 'template-parts/events', null, array( 'items' => $next ) ); ?><?php else : ?><p class="empty">Belum ada event terjadwal. Lihat <a href="<?php echo esc_url( apu_news_url() ); ?>">kabar terbaru</a> dari prodi.</p><?php endif; ?>
  </section>
  <?php endif; ?>
  <?php if ( $past->posts ) : ?>
  <section class="events-past">
    <h2 class="events-h">Sudah selesai</h2>
    <?php get_template_part( 'template-parts/events', null, array( 'items' => $past->posts ) ); ?>
    <?php $links = paginate_links( array( 'total' => $past->max_num_pages, 'current' => $paged, 'prev_text' => 'Sebelumnya', 'next_text' => 'Berikutnya', 'mid_size' => 1 ) ); ?>
    <?php if ( $links ) : ?><nav class="navigation" aria-label="Halaman event"><div class="nav-links"><?php echo $links; // phpcs:ignore ?></div></nav><?php endif; ?>
  </section>
  <?php endif; ?>
</div>
	<?php
endwhile;
get_footer();
