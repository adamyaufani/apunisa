<?php
/**
 * Tipe konten: slide hero, event, dosen, publikasi, testimoni alumni, mitra, dan dokumen unduhan.
 */
defined( 'ABSPATH' ) || exit;

function apu_register_types() {
	$types = array(
		// slug            => array( jamak, tunggal, ikon, dukungan, slug publik ).
		'apu_slide'     => array( 'Slide Hero', 'Slide', 'dashicons-slides', array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ), '' ),
		'apu_dosen'     => array( 'Dosen', 'Dosen', 'dashicons-welcome-learn-more', array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ), 'dosen' ),
		'apu_event'     => array( 'Event', 'Event', 'dashicons-calendar-alt', array( 'title', 'editor', 'excerpt', 'thumbnail' ), 'event' ),
		'apu_publikasi' => array( 'Publikasi', 'Publikasi', 'dashicons-media-text', array( 'title' ), '' ),
		'apu_testimoni' => array( 'Testimoni Alumni', 'Testimoni', 'dashicons-format-quote', array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ), '' ),
		'apu_mitra'     => array( 'Mitra', 'Mitra', 'dashicons-groups', array( 'title', 'thumbnail', 'page-attributes' ), '' ),
		'apu_dokumen'   => array( 'Dokumen', 'Dokumen', 'dashicons-download', array( 'title', 'excerpt', 'page-attributes' ), '' ),
	);
	$pos = 21;
	foreach ( $types as $type => $t ) {
		list( $many, $one, $icon, $supports, $slug ) = $t;
		register_post_type( $type, array(
			'labels'        => array(
				'name'               => $many,
				'singular_name'      => $one,
				'add_new'            => 'Tambah',
				'add_new_item'       => "Tambah $one",
				'edit_item'          => "Edit $one",
				'new_item'           => "$one baru",
				'view_item'          => "Lihat $one",
				'search_items'       => "Cari $one",
				'not_found'          => 'Belum ada isi.',
				'not_found_in_trash' => 'Tong sampah kosong.',
				'all_items'          => "Semua $many",
				'featured_image'     => 'apu_mitra' === $type ? 'Logo' : 'Foto',
				'set_featured_image' => 'apu_mitra' === $type ? 'Pilih logo' : 'Pilih foto',
			),
			'public'          => (bool) $slug,
			'show_ui'         => true,
			'capability_type' => 'page', // Konten sitewide dikelola Editor/Administrator, bukan Author.
			'has_archive'     => false, // Daftarnya memakai halaman dengan templat Dosen, Event, atau Publikasi.
			'rewrite'       => $slug ? array( 'slug' => $slug, 'with_front' => false ) : false,
			'menu_icon'     => $icon,
			'menu_position' => $pos++,
			'supports'      => $supports,
			'show_in_rest'  => false,
		) );
	}
	register_taxonomy( 'apu_jenis', 'apu_dokumen', array(
		'labels'            => array( 'name' => 'Jenis dokumen', 'singular_name' => 'Jenis dokumen', 'add_new_item' => 'Tambah jenis dokumen', 'edit_item' => 'Edit jenis dokumen', 'search_items' => 'Cari jenis', 'all_items' => 'Semua jenis' ),
		'public'            => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
		'rewrite'           => false,
	) );
}
add_action( 'init', 'apu_register_types' );

add_action( 'after_switch_theme', function () {
	apu_register_types();
	flush_rewrite_rules();
} );
add_action( 'switch_theme', function () {
	flush_rewrite_rules();
} );
/** Segarkan aturan URL satu kali setelah tema diperbarui. */
add_action( 'admin_init', function () {
	if ( get_option( 'apu_version' ) !== APU_VERSION ) {
		flush_rewrite_rules();
		update_option( 'apu_version', APU_VERSION );
	}
} );

/** Publikasi: tahun terbaru dulu. Tahun selalu tersimpan lewat kotak isian. */
function apu_pub_order() {
	return array(
		'meta_key' => '_apu_tahun',
		'orderby'  => array( 'meta_value_num' => 'DESC', 'date' => 'DESC' ),
	);
}

/** Subhalaman seperti /dosen/dosen-tamu/ berbagi alamat dengan profil dosen: dahulukan halamannya. */
add_filter( 'request', function ( $vars ) {
	foreach ( array( 'apu_dosen', 'apu_event' ) as $key ) {
		if ( isset( $vars[ $key ] ) && ( ! is_string( $vars[ $key ] ) || preg_match( '/[\x00-\x1F\x7F\\\\]|\.\./', $vars[ $key ] ) ) ) {
			unset( $vars[ $key ] ); // Parameter publik berbentuk array atau path berbahaya tidak boleh masuk ke API path/query.
		}
	}
	if ( ! empty( $vars['apu_dosen'] ) && ! get_page_by_path( $vars['apu_dosen'], OBJECT, 'apu_dosen' ) && get_page_by_path( 'dosen/' . $vars['apu_dosen'] ) ) {
		return array( 'pagename' => 'dosen/' . $vars['apu_dosen'] );
	}
	// /event/page/2/ adalah halaman kedua daftar Event, bukan event bernama "page".
	if ( 'page' === ( $vars['apu_event'] ?? '' ) && isset( $vars['page'] ) && is_string( $vars['page'] ) && apu_page_id( 'event' ) ) {
		$page_num = trim( $vars['page'], '/' );
		if ( ctype_digit( $page_num ) && (int) $page_num > 0 ) {
			return array( 'pagename' => get_page_uri( apu_page_id( 'event' ) ), 'paged' => (int) $page_num );
		}
	}
	return $vars;
} );

/** Tulisan yang hanya menjadi banner: hilangkan dari daftar kabar, arsip, pencarian, feed, dan sitemap. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || $q->is_singular() || $q->get( 'apu_banner' ) ) {
		return;
	}
	$type = $q->get( 'post_type' );
	if ( $type && 'any' !== $type && ! in_array( 'post', (array) $type, true ) ) {
		return;
	}
	if ( apu_banner_only_ids() ) {
		$q->set( 'post__not_in', array_merge( (array) $q->get( 'post__not_in' ), apu_banner_only_ids() ) );
	}
} );

/** Alamat banner lokal diteruskan ke halaman tujuan; redirect eksternal otomatis tidak diizinkan. */
add_action( 'template_redirect', function () {
	if ( is_preview() ) {
		return;
	}
	$to = '';
	if ( is_singular( 'post' ) && has_category( 'highlight' ) && ! post_password_required() ) {
		$to = apu_url( apu_meta( 'tautan', get_queried_object_id() ) );
	} elseif ( is_singular( 'apu_dosen' ) && apu_meta( 'jenis', get_queried_object_id() ) ) {
		$to = apu_page_url( 'dosen-tamu' );
	}
	if ( $to && apu_is_local_url( $to ) ) {
		wp_safe_redirect( $to, 302, 'AP UNISA' );
		exit;
	}
} );
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $type ) {
	if ( 'apu_dosen' === $type ) {
		$args['post__in'] = array_merge( array( 0 ), wp_list_pluck( apu_dosen_list(), 'ID' ) );
	}
	return $args;
}, 10, 2 );
