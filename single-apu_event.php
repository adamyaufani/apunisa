<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$locked = post_password_required();
	$done   = $locked ? false : apu_event_done( get_the_ID() );
	$rows   = $locked ? array() : array_filter( array( 'Tanggal' => apu_event_date( get_the_ID() ), 'Jam' => apu_meta( 'jam' ), 'Tempat' => apu_meta( 'tempat' ) ) );
	$list   = apu_page_url( 'event' );
	?>
<header class="page-head">
  <div class="wrap">
    <?php if ( $list ) : ?><p class="kicker"><a href="<?php echo esc_url( $list ); ?>">Event</a></p><?php endif; ?>
    <h1><?php echo esc_html( get_the_title() ); ?></h1>
  </div>
</header>
<?php if ( $locked ) : ?>
<div class="wrap entry"><?php echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- keluaran resmi WordPress. ?></div>
<?php else : ?>
<div class="wrap event">
  <div class="event-main">
    <?php if ( has_post_thumbnail() ) : ?><figure class="event-photo"><?php the_post_thumbnail( 'large', array( 'loading' => false, 'sizes' => '(max-width: 860px) 100vw, 760px' ) ); ?></figure><?php endif; ?>
    <div class="entry"><?php the_content(); ?></div>
  </div>
  <aside class="event-box" aria-label="Waktu dan tempat">
    <?php if ( $done ) : ?><p class="event-done">Event ini sudah selesai.</p><?php endif; ?>
    <dl><?php foreach ( $rows as $label => $v ) : ?><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $v ); ?></dd><?php endforeach; ?></dl>
    <?php if ( ! $done ) { apu_button( apu_meta( 'tombol' ) ? apu_meta( 'tombol' ) : 'Daftar event', apu_meta( 'daftar' ) ); } ?>
    <?php get_template_part( 'template-parts/share' ); ?>
  </aside>
</div>
<?php endif; ?>
	<?php
endwhile;
get_footer();
