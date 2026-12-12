<?php
/**
 * Kartu dosen. $args['info']: 'bidang' (bawaan), 'jabatan', atau 'semua'.
 */
defined( 'ABSPATH' ) || exit;
$info = $args['info'] ?? 'bidang';
?>
<a class="person fade" href="<?php the_permalink(); ?>">
  <div class="photo"><?php the_post_thumbnail( 'medium_large', array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 860px) 50vw, 285px' ) ); ?></div>
  <h3><?php echo esc_html( get_the_title() ); ?></h3>
  <?php if ( 'bidang' !== $info && apu_meta( 'jabatan' ) ) : ?><p class="role"><?php echo esc_html( apu_meta( 'jabatan' ) ); ?></p><?php endif; ?>
  <?php if ( 'jabatan' !== $info ) : ?><p><?php echo esc_html( apu_meta( 'bidang' ) ); ?></p><?php endif; ?>
</a>
