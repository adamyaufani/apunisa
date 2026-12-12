<?php
/**
 * Dukungan tema, menu, aset, dan penyesuaian query.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_post_type_support( 'page', 'excerpt' ); // Menjadi paragraf pengantar di kepala halaman.
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );
	register_nav_menus( array(
		'utama'    => 'Menu utama (header)',
		'daftar'   => 'Submenu tombol Daftar',
		'footer-1' => 'Footer kolom 1',
		'footer-2' => 'Footer kolom 2',
	) );
	$GLOBALS['content_width'] = 760;
} );

/** Header dasar untuk mengurangi clickjacking, MIME sniffing, dan kebocoran referrer. CSP/HSTS diatur di server produksi. */
add_action( 'send_headers', function () {
	if ( headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header_remove( 'X-Powered-By' );
} );

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	foreach ( array( 'fonts', 'main', 'pages' ) as $css ) {
		wp_enqueue_style( "apu-$css", "$uri/assets/css/$css.css", array(), filemtime( "$dir/assets/css/$css.css" ) );
	}
	wp_enqueue_script( 'apu-main', "$uri/assets/js/main.js", array(), filemtime( "$dir/assets/js/main.js" ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );

add_filter( 'wp_preload_resources', function ( $res ) {
	foreach ( array( 'regular', 'bold' ) as $f ) {
		$res[] = array(
			'href'        => get_template_directory_uri() . "/assets/fonts/OpenSauceSans-$f.ttf",
			'as'          => 'font',
			'type'        => 'font/ttf',
			'crossorigin' => 'anonymous',
		);
	}
	return $res;
} );

/** Meta, Open Graph, schema.org, dan ikon situs ada di inc/seo.php. */

/** Menu berisi "#profil" tetap berfungsi dari halaman dalam. */
add_filter( 'nav_menu_link_attributes', function ( $atts ) {
	if ( ! empty( $atts['href'] ) && '#' === $atts['href'][0] && '#' !== $atts['href'] ) {
		$atts['href'] = apu_url( $atts['href'] );
	}
	return $atts;
} );

/** Menu cadangan sebelum editor membuat menu sendiri. */
function apu_default_menu( $args ) {
	$items = array( '#profil' => 'Profil', '#jalur' => 'Akademik', '/dosen/' => 'Dosen', '#kabar' => 'Kabar', '#alumni' => 'Alumni', '#kontak' => 'Kontak' );
	echo '<ul class="' . esc_attr( $args['menu_class'] ) . '">';
	foreach ( $items as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( apu_url( $url ) ), esc_html( $label ) );
	}
	echo '</ul>';
}

add_filter( 'excerpt_length', function () {
	return 28;
} );
add_filter( 'excerpt_more', function () {
	return '…';
} );

/** Judul arsip tanpa awalan "Kategori:". */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/** Tandai menu Dosen atau Event saat membuka salah satu isinya. */
add_filter( 'nav_menu_css_class', function ( $classes, $item ) {
	$list = is_singular( 'apu_dosen' ) ? 'dosen' : ( is_singular( 'apu_event' ) ? 'event' : '' );
	if ( $list && 'page' === $item->object && apu_page_id( $list ) === (int) $item->object_id ) {
		$classes[] = 'current-menu-item';
	}
	return $classes;
}, 10, 2 );
