<?php defined( 'ABSPATH' ) || exit; ?>
<div class="quotes">
  <?php foreach ( $args['items'] as $t ) : ?>
  <?php if ( post_password_required( $t ) ) { continue; } ?>
  <figure class="quote fade<?php echo has_post_thumbnail( $t ) ? ' has-photo' : ''; ?>">
    <blockquote>"<?php echo esc_html( get_the_excerpt( $t ) ); ?>"</blockquote>
    <figcaption>
      <?php echo get_the_post_thumbnail( $t, 'medium_large', array( 'class' => 'quote-photo', 'alt' => '', 'loading' => 'lazy', 'sizes' => '96px' ) ); ?>
      <div><b><?php echo esc_html( get_the_title( $t ) ); ?></b><?php echo esc_html( apu_meta( 'ket', $t->ID ) ); ?></div>
    </figcaption>
  </figure>
  <?php endforeach; ?>
</div>
