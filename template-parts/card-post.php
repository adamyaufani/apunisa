<?php defined( 'ABSPATH' ) || exit; ?>
<li><a class="feat" href="<?php the_permalink(); ?>">
  <div class="photo"><?php the_post_thumbnail( 'medium_large', array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 620px) 100vw, (max-width: 980px) 50vw, 375px' ) ); ?></div>
  <?php if ( 'post' === get_post_type() ) : apu_post_meta(); else : $apu_pto = get_post_type_object( get_post_type() ); ?><p class="meta"><b><?php echo esc_html( $apu_pto ? $apu_pto->labels->singular_name : '' ); ?></b></p><?php endif; ?>
  <h2><?php echo esc_html( get_the_title() ); ?></h2>
</a></li>
