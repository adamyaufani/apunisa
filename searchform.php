<?php
defined( 'ABSPATH' ) || exit;
$apu_id = wp_unique_id( 's-' );
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
  <label class="sr" for="<?php echo esc_attr( $apu_id ); ?>">Cari di situs</label>
  <input type="search" id="<?php echo esc_attr( $apu_id ); ?>" name="s" value="<?php echo get_search_query(); ?>" placeholder="Cari di situs">
  <button type="submit" class="btn">Cari</button>
</form>
