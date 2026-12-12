<?php
/**
 * Daftar event. $args['items']: array WP_Post.
 */
defined( 'ABSPATH' ) || exit;
?>
<ul class="events">
  <?php
  foreach ( $args['items'] as $e ) :
    $day = apu_event_day( $e->ID );
    ?>
  <li><a href="<?php echo esc_url( get_permalink( $e ) ); ?>">
    <span class="event-day" aria-hidden="true"><b><?php echo esc_html( $day[0] ); ?></b><?php echo esc_html( $day[1] ); ?></span>
    <div><h3><?php echo esc_html( get_the_title( $e ) ); ?></h3><p class="event-meta"><?php echo esc_html( implode( ' · ', array_filter( array( apu_event_date( $e->ID ), apu_meta( 'jam', $e->ID ), apu_meta( 'tempat', $e->ID ) ) ) ) ); ?></p><?php if ( $e->post_excerpt && ! post_password_required( $e ) ) : ?><p><?php echo esc_html( get_the_excerpt( $e ) ); ?></p><?php endif; ?></div>
  </a></li>
  <?php endforeach; ?>
</ul>
