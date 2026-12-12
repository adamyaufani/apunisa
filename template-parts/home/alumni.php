<?php
defined( 'ABSPATH' ) || exit;
$quotes   = apu_items( 'apu_testimoni', empty( $args['page'] ) ? 4 : -1 )->posts;
$partners = array_values( array_filter( apu_items( 'apu_mitra' )->posts, 'has_post_thumbnail' ) );
if ( ( ! apu( 'alumni_show' ) && empty( $args['page'] ) ) || ( ! $quotes && ! $partners ) ) {
	return;
}
?>
<section class="sec soft" id="alumni">
  <div class="wrap">
    <?php if ( $quotes ) : ?>
    <?php apu_kicker( apu( 'alumni_kicker' ) ); ?>
    <h2><?php echo esc_html( apu( 'alumni_judul' ) ); ?></h2>
    <?php get_template_part( 'template-parts/quotes', null, array( 'items' => $quotes ) ); ?>
    <?php endif; ?>
    <?php if ( $partners ) : ?>
    <div class="partners">
      <p><?php echo esc_html( apu( 'mitra_judul' ) ); ?></p>
      <div class="partners-marquee">
        <ul>
          <?php
          // Dua salinan identik agar geseran -50% menyambung; tiap salinan diulang sampai cukup lebar.
          $set    = count( $partners );
          $copies = max( 1, (int) ceil( 5 / $set ) );
          for ( $i = 0; $i < $set * $copies * 2; $i++ ) :
            $m   = $partners[ $i % $set ];
            $dup = $i >= $set;
            ?>
          <li<?php echo $dup ? ' aria-hidden="true"' : ''; ?>><?php echo get_the_post_thumbnail( $m, 'medium', array( 'alt' => $dup ? '' : get_the_title( $m ), 'loading' => 'lazy', 'sizes' => '150px' ) ); ?></li>
          <?php endfor; ?>
        </ul>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
