<?php
/**
 * AP UNISA: titik masuk tema.
 */
defined( 'ABSPATH' ) || exit;

define( 'APU_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

foreach ( array( 'options', 'helpers', 'setup', 'customizer', 'post-types', 'meta', 'seo', 'menu', 'lang', 'update', 'seed-pages', 'seed' ) as $apu_file ) {
	require get_template_directory() . "/inc/$apu_file.php";
}
