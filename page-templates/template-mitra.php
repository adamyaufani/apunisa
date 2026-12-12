<?php
/**
 * Template Name: Mitra kerja sama
 *
 * Isi halaman, diikuti semua mitra dengan logo dan bentuk kerja samanya.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	apu_page_content();
	$partners = apu_items( 'apu_mitra' )->posts;
	?>
<div class="wrap list-page">
  <?php if ( $partners ) : ?>
  <ul class="mitra">
    <?php foreach ( $partners as $m ) : ?>
    <li>
      <div class="mitra-logo"><?php echo get_the_post_thumbnail( $m, 'medium', array( 'alt' => '', 'loading' => 'lazy' ) ); ?></div>
      <div>
        <h2><?php if ( apu_meta( 'url', $m->ID ) ) : ?><a href="<?php echo esc_url( apu_meta( 'url', $m->ID ) ); ?>"><?php echo esc_html( get_the_title( $m ) ); ?></a><?php else : echo esc_html( get_the_title( $m ) ); endif; ?></h2>
        <?php if ( apu_meta( 'ket', $m->ID ) ) : ?><p><?php echo esc_html( apu_meta( 'ket', $m->ID ) ); ?></p><?php endif; ?>
      </div>
    </li>
    <?php endforeach; ?>
  </ul>
  <?php else : ?><p class="empty">Data mitra belum diisi.</p><?php endif; ?>
</div>
	<?php
endwhile;
get_footer();
