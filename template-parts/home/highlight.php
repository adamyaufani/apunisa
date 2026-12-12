<?php
/**
 * Carousel Highlight: tulisan terbaru berkategori "highlight". Yang punya banner tampil sebagai gambar saja (teks sudah ada di gambarnya);
 * yang tidak punya memakai Gambar unggulan dengan judul di atasnya.
 */
defined( 'ABSPATH' ) || exit;
$q     = apu( 'highlight_show' ) ? new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'has_password' => false, 'category_name' => 'highlight', 'posts_per_page' => max( 1, (int) apu( 'highlight_jumlah' ) ), 'ignore_sticky_posts' => true, 'no_found_rows' => true, 'apu_banner' => true ) ) : null;
$items = array();
foreach ( $q ? $q->posts : array() as $p ) {
	$banner = (int) apu_meta( 'banner', $p->ID );
	$image  = $banner && wp_get_attachment_image_url( $banner, 'full' ) ? $banner : (int) get_post_thumbnail_id( $p );
	if ( $image ) {
		$items[] = array( 'post' => $p, 'image' => $image, 'plain' => $image !== $banner );
	}
}
if ( ! $items ) {
	return;
}
$n = count( $items );
?>
<section class="hl" id="highlight" aria-roledescription="carousel" aria-labelledby="highlight-h">
  <div class="wrap"><h2 id="highlight-h"><?php echo esc_html( apu( 'highlight_judul' ) ); ?></h2></div>
  <div class="hl-stage">
    <?php
    foreach ( $items as $i => $it ) :
      $item = $it['post'];
      $o    = $i > $n / 2 ? $i - $n : $i; // Sama dengan hitungan di main.js, supaya tampil benar sebelum JS jalan.
      $url  = apu_url( apu_meta( 'tautan', $item->ID ) );
      $url  = $url ? $url : get_permalink( $item );
      $hp   = $it['plain'] ? 0 : (int) apu_meta( 'banner_ponsel', $item->ID );
      $src  = $hp ? wp_get_attachment_image_src( $hp, 'full' ) : false;
      $alt  = $it['plain'] ? '' : get_the_title( $item );
      ?>
    <article class="hl-card<?php echo $it['plain'] ? ' hl-plain' : ''; ?>" data-o="<?php echo (int) $o; ?>" style="--o:<?php echo (int) $o; ?>" aria-roledescription="slide">
      <a href="<?php echo esc_url( $url ); ?>">
        <picture>
          <?php if ( $src ) : // Ukuran wajib ditulis, kalau tidak gambar ponsel memakai perbandingan gambar desktop. ?><source media="(max-width: 760px)" srcset="<?php echo esc_attr( wp_get_attachment_image_srcset( $hp, 'full' ) ?: $src[0] ); ?>" sizes="82vw" width="<?php echo (int) $src[1]; ?>" height="<?php echo (int) $src[2]; ?>"><?php endif; ?>
          <?php echo wp_get_attachment_image( $it['image'], 'full', false, array( 'alt' => $alt, 'loading' => 'lazy', 'draggable' => 'false', 'sizes' => '(max-width: 760px) 82vw, (max-width: 1290px) 76vw, 980px' ) ); ?>
        </picture>
        <?php if ( $it['plain'] ) : ?><h3><?php echo esc_html( get_the_title( $item ) ); ?></h3><?php endif; ?>
      </a>
    </article>
    <?php endforeach; ?>
  </div>
  <?php if ( $n > 1 ) : ?>
  <div class="hl-ui">
    <button type="button" data-d="-1" aria-label="Highlight sebelumnya"><?php echo apu_icon( 'kiri' ); // phpcs:ignore ?></button>
    <div class="hl-dots"><?php for ( $i = 1; $i <= $n; $i++ ) : ?><button type="button" aria-label="Highlight <?php echo (int) $i; ?>"<?php echo 1 === $i ? ' aria-current="true"' : ''; ?>><i></i></button><?php endfor; ?></div>
    <button type="button" data-d="1" aria-label="Highlight berikutnya"><?php echo apu_icon( 'kanan' ); // phpcs:ignore ?></button>
  </div>
  <?php endif; ?>
</section>
