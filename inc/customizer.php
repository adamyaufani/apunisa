<?php
/**
 * Membuat isian di Tampilan > Sesuaikan dari apu_schema().
 */
defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', function ( $wpc ) {
	$wpc->add_panel( 'apu', array( 'title' => 'Isi Tema AP UNISA', 'priority' => 20, 'description' => 'Teks, tautan, dan gambar di beranda, header, dan footer. Slide, highlight, dosen, publikasi, testimoni, dan mitra diatur dari menu samping admin.' ) );

	foreach ( apu_schema() as $id => $section ) {
		$wpc->add_section( "apu_$id", array( 'title' => $section[0], 'panel' => 'apu' ) );
		foreach ( $section[1] as $key => $f ) {
			list( $label, $type, $default ) = $f;
			$sanitize = array(
				'textarea' => 'sanitize_textarea_field',
				'url'      => 'apu_sanitize_link',
				'check'    => 'absint',
				'image'    => 'apu_sanitize_image',
				'number'   => 'absint',
				'date'     => 'apu_sanitize_date',
			);
			$name = "apu_$key";
			$wpc->add_setting( $name, array(
				'default'           => 'image' === $type ? 0 : $default,
				'sanitize_callback' => is_array( $type ) ? function ( $v ) use ( $type, $default ) {
					return isset( $type[ $v ] ) ? $v : $default;
				} : ( $sanitize[ $type ] ?? 'sanitize_text_field' ),
			) );
			$args = array( 'label' => $label, 'section' => "apu_$id" );
			if ( 'image' === $type ) {
				$args['mime_type']   = 'image';
				$args['description'] = 'Kosong berarti memakai gambar bawaan tema.';
				$wpc->add_control( new WP_Customize_Media_Control( $wpc, $name, $args ) );
				continue;
			}
			if ( is_array( $type ) ) {
				$args['type']    = 'select';
				$args['choices'] = $type;
			} else {
				// Tipe "text" untuk tautan agar "#profil" dan "/halaman/" bisa diketik.
				$args['type'] = array( 'check' => 'checkbox', 'url' => 'text' )[ $type ] ?? $type;
			}
			$wpc->add_control( $name, $args );
		}
	}
} );

/** Hanya ID attachment gambar yang valid. */
function apu_sanitize_image( $v ) {
	$id = absint( $v );
	return $id && wp_attachment_is_image( $id ) ? $id : 0;
}

/** Menerima URL HTTP(S) penuh (tanpa kredensial), "#bagian", atau "/halaman/"; menolak skema, backslash, dan bentuk input lain. */
function apu_sanitize_link( $v ) {
	if ( ! is_scalar( $v ) ) {
		return '';
	}
	$v = trim( (string) $v );
	if ( '' === $v || preg_match( '/[\x00-\x1F\x7F\\\\]/', $v ) ) {
		return '';
	}
	if ( '#' === $v[0] || ( '/' === $v[0] && '//' !== substr( $v, 0, 2 ) ) ) {
		return esc_url_raw( $v, array( 'http', 'https' ) );
	}
	$parts = wp_parse_url( $v );
	if ( false === $parts || empty( $parts['scheme'] ) || empty( $parts['host'] ) || ! empty( $parts['user'] ) || ! empty( $parts['pass'] ) || ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) ) {
		return '';
	}
	return esc_url_raw( $v, array( 'http', 'https' ) );
}

/** Hanya tanggal kalender yang benar-benar ada, dalam format Y-m-d. */
function apu_sanitize_date( $v ) {
	if ( ! is_scalar( $v ) ) {
		return '';
	}
	$v = (string) $v;
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ) {
		return '';
	}
	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $v );
	return $date && $date->format( 'Y-m-d' ) === $v ? $v : '';
}
