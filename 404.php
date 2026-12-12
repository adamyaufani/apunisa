<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<header class="page-head">
  <div class="wrap">
    <h1>Halaman tidak ditemukan</h1>
    <p class="lead">Alamatnya mungkin berubah atau halamannya sudah dihapus. Coba cari, atau mulai lagi dari beranda.</p>
    <?php get_search_form(); ?>
    <p class="row"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ke beranda</a><a class="btn btn-ghost" href="<?php echo esc_url( apu_news_url() ); ?>">Baca kabar terbaru</a></p>
  </div>
</header>
<?php get_footer(); ?>
