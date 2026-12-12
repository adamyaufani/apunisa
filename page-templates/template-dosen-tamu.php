<?php
/**
 * Template Name: Dosen tamu
 *
 * Filter dosen, lalu nama dosen tamu dari menu Dosen per jenis. Isi halaman tampil di bawahnya sebagai catatan.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head', null, array( 'side' => false ) );
	$groups = array( 'Akademisi' => array(), 'Pejabat dan praktisi' => array() );
	foreach ( apu_dosen_list( 'tamu' ) as $p ) {
		$groups[ 'akademisi' === apu_meta( 'jenis', $p->ID ) ? 'Akademisi' : 'Pejabat dan praktisi' ][] = $p;
	}
	$groups = array_filter( $groups );
	?>
<div class="wrap list-page">
  <?php get_template_part( 'template-parts/dosen-filter' ); ?>
  <div class="guests">
    <?php foreach ( $groups as $label => $people ) : ?>
    <h2><?php echo esc_html( $label ); ?></h2>
    <ul>
      <?php foreach ( $people as $p ) :
        $thumb = get_the_post_thumbnail( $p, 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) );
        if ( ! $thumb ) {
          $plain = preg_replace( '/\b(Prof|Drs|Dr|Phil|Ir|Hj|H|S\.[A-Za-z.]+|M\.[A-Za-z.]+|SH|MH|MA|MM|SE|MSi)\.?\s*/i', '', get_the_title( $p ) );
          $words = preg_split( '/\s+/', trim( preg_replace( '/[,.;]+/', ' ', $plain ) ) );
          $ini   = strtoupper( mb_substr( $words[0] ?? 'D', 0, 1 ) . mb_substr( $words[1] ?? ( $words[0] ?? '' ), 0, 1 ) );
          $thumb = '<span class="guest-ini" aria-hidden="true">' . esc_html( $ini ) . '</span>';
        }
        ?>
      <li><?php echo $thumb; // phpcs:ignore ?><div><strong><?php echo esc_html( get_the_title( $p ) ); ?></strong><?php if ( apu_meta( 'asal', $p->ID ) ) : ?><br><?php echo esc_html( apu_meta( 'asal', $p->ID ) ); endif; ?></div></li>
      <?php endforeach; ?>
    </ul>
    <?php endforeach; ?>
    <?php if ( ! $groups ) : ?><p class="empty">Data dosen tamu belum diisi.</p><?php endif; ?>
    <?php the_content(); ?>
  </div>
</div>
	<?php
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
