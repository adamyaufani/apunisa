<?php
/**
 * Pilihan bahasa dari plugin GTranslate, tampil sebagai bendera kecil sebaris di header, di samping menu Kontak
 * (permintaan klien, contoh pmb.unisayogya.ac.id). Tombol melayang GTranslate disembunyikan supaya tidak dobel.
 * Bahasanya diatur di Sesuaikan > Identitas (kode GTranslate, dipisah koma). Tanpa plugin GTranslate, tidak tampil apa-apa.
 */

defined( 'ABSPATH' ) || exit;

/** Bendera bahasa untuk header, kosong bila GTranslate tidak aktif. */
function apu_lang_switcher() {
	if ( ! shortcode_exists( 'gtranslate' ) ) {
		return '';
	}
	$langs = array_values( array_filter( array_map( 'trim', explode( ',', strtolower( (string) apu( 'bahasa' ) ) ) ), function ( $code ) {
		return 1 === preg_match( '/^[a-z]{2,3}(?:-[a-z]{2,4})?$/', $code );
	} ) );
	$force = function ( $o ) use ( $langs ) {
		$o = is_array( $o ) ? $o : array();
		if ( $langs ) {
			$o['fincl_langs'] = $langs; // daftar bendera untuk tampilan "flags"
		}
		$o['flag_size'] = 24;
		return $o;
	};
	add_filter( 'option_GTranslate', $force );
	add_filter( 'default_option_GTranslate', $force );
	$html = do_shortcode( '[gtranslate widget_look="flags"]' );
	remove_filter( 'option_GTranslate', $force );
	remove_filter( 'default_option_GTranslate', $force );
	return trim( $html ) ? '<div class="nav-lang notranslate" aria-label="Pilih bahasa" role="group">' . $html . '</div>' : '';
}

/** Bendera di header menggantikan tombol melayang GTranslate. */
add_action( 'wp', function () {
	if ( function_exists( 'gtranslate_display_floating' ) ) {
		remove_action( 'wp_footer', 'gtranslate_display_floating' );
	}
} );
