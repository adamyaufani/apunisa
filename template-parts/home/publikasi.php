<?php
defined( 'ABSPATH' ) || exit;
$q = apu( 'publikasi_show' ) ? apu_items( 'apu_publikasi', 4, apu_pub_order() ) : null;
if ( ! $q || ! $q->have_posts() ) {
	return;
}
?>
<section class="sec soft" id="publikasi">
  <div class="wrap">
    <div class="row-head">
      <div><?php apu_kicker( apu( 'publikasi_kicker' ) ); ?><h2><?php echo esc_html( apu( 'publikasi_judul' ) ); ?></h2><p><?php echo esc_html( apu( 'publikasi_isi' ) ); ?></p></div>
      <?php if ( apu_page_url( 'publikasi' ) ) : ?><a class="link" href="<?php echo esc_url( apu_page_url( 'publikasi' ) ); ?>">Semua publikasi</a><?php endif; ?>
    </div>
    <ul class="pubs">
      <?php
      while ( $q->have_posts() ) {
        $q->the_post();
        get_template_part( 'template-parts/card-publikasi' );
      }
      wp_reset_postdata();
      ?>
    </ul>
  </div>
</section>
