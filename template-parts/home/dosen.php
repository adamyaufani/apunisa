<?php
defined( 'ABSPATH' ) || exit;
$q = apu( 'dosen_show' ) ? apu_items( 'apu_dosen', 4, array( 'meta_key' => '_apu_beranda', 'meta_value' => '1' ) ) : null;
if ( ! $q || ! $q->have_posts() ) {
	return;
}
?>
<section class="sec soft" id="dosen">
  <div class="wrap">
    <div class="row-head">
      <div><?php apu_kicker( apu( 'dosen_kicker' ) ); ?><h2><?php echo esc_html( apu( 'dosen_judul' ) ); ?></h2><p><?php echo esc_html( apu( 'dosen_isi' ) ); ?></p></div>
      <?php if ( apu_page_url( 'dosen' ) ) : ?><a class="link" href="<?php echo esc_url( apu_page_url( 'dosen' ) ); ?>">Semua dosen</a><?php endif; ?>
    </div>
    <div class="lect">
      <?php
      while ( $q->have_posts() ) {
        $q->the_post();
        get_template_part( 'template-parts/card-dosen' );
      }
      wp_reset_postdata();
      ?>
    </div>
  </div>
</section>
