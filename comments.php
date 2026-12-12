<?php
defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
	return;
}
?>
<section class="wrap comments" id="comments">
  <?php if ( have_comments() ) : ?>
  <h2><?php echo esc_html( number_format_i18n( get_comments_number() ) ); ?> komentar</h2>
  <ol><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 40 ) ); ?></ol>
  <?php the_comments_pagination(); ?>
  <?php endif; ?>
  <?php comment_form( array( 'class_submit' => 'btn btn-primary' ) ); ?>
</section>
