<?php
/**
 * Daftar kabar, arsip kategori/tanggal, dan hasil pencarian.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$news = is_home() || is_category();
if ( is_search() ) {
	$heading = sprintf( 'Hasil pencarian "%s"', get_search_query( false ) );
} elseif ( is_home() ) {
	$heading = get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : 'Kabar';
} else {
	$heading = wp_strip_all_tags( get_the_archive_title() );
}
?>
<header class="page-head">
  <div class="wrap">
    <h1><?php echo esc_html( $heading ); ?></h1>
    <?php if ( get_the_archive_description() ) : ?><div class="lead"><?php echo wp_kses_post( get_the_archive_description() ); ?></div><?php elseif ( is_home() ) : ?><p class="lead"><?php echo esc_html( apu( 'kabar_judul' ) ); ?>.</p><?php endif; ?>
    <?php if ( is_search() ) { get_search_form(); } ?>
  </div>
</header>
<div class="wrap list-page">
  <?php if ( $news ) : ?>
  <ul class="chips" aria-label="Kategori kabar">
    <li><a href="<?php echo esc_url( apu_news_url() ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>>Semua</a></li>
    <?php
    // "Berita" dan "Headline" memuat hampir semua tulisan, jadi sudah terwakili oleh "Semua". "Highlight" hanya penanda untuk beranda.
    $umum = get_terms( array( 'taxonomy' => 'category', 'slug' => array( 'berita', 'headline', 'highlight' ), 'fields' => 'ids' ) );
    wp_list_categories( array( 'exclude' => $umum, 'title_li' => '', 'hide_title_if_empty' => true, 'depth' => 1, 'show_option_none' => '', 'orderby' => 'count', 'order' => 'DESC', 'number' => 8 ) ); ?>
  </ul>
  <?php endif; ?>
  <?php if ( have_posts() ) : ?>
  <ul class="cards">
    <?php
    while ( have_posts() ) {
      the_post();
      get_template_part( 'template-parts/card-post' );
    }
    ?>
  </ul>
  <?php the_posts_pagination( array( 'prev_text' => 'Sebelumnya', 'next_text' => 'Berikutnya', 'mid_size' => 1 ) ); ?>
  <?php else : ?>
  <p class="empty"><?php echo is_search() ? 'Tidak ada hasil. Coba kata kunci lain yang lebih umum.' : 'Belum ada tulisan di sini.'; ?></p>
  <?php endif; ?>
</div>
<?php get_footer(); ?>
