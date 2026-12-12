<?php
/**
 * Kepala halaman: judul, pengantar dari kolom Kutipan (atau $args['lead']).
 * Subhalaman yang punya saudara mendapat sidebar; penutupnya apu_page_end(), dipanggil di cta.php dan footer.php.
 */
defined( 'ABSPATH' ) || exit;
$lead   = has_excerpt() && ! post_password_required() ? get_the_excerpt() : ( $args['lead'] ?? '' );
$parent = wp_get_post_parent_id();
$kin    = apu_children( $parent );
?>
<header class="page-head">
  <div class="wrap">
    <?php if ( $parent ) : ?><p class="kicker"><a href="<?php echo esc_url( get_permalink( $parent ) ); ?>"><?php echo esc_html( get_the_title( $parent ) ); ?></a></p><?php endif; ?>
    <h1><?php echo esc_html( get_the_title() ); ?></h1>
    <?php if ( $lead ) : ?><p class="lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
  </div>
</header>
<?php
if ( count( $kin ) > 1 && ( $args['side'] ?? true ) ) {
	$GLOBALS['apu_side'] = array( 'id' => get_the_ID(), 'parent' => $parent, 'kin' => $kin );
	echo '<div class="wrap with-side"><div class="side-main">';
}
