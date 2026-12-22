<?php
/**
 * Pembaruan tema dari server sendiri, bukan dari wordpress.org.
 *
 * WordPress membaca berkas manifes JSON di alamat pembaruan, membandingkan versinya dengan Version di style.css,
 * lalu menampilkan "Pembaruan tersedia" di Dasbor > Pembaruan dan Tampilan > Tema seperti tema biasa.
 *
 * Alamat manifes (pilih salah satu, yang pertama menang):
 *   1. define( 'APU_UPDATE_URL', 'https://…/update.json' ); di wp-config.php
 *   2. baris "Update URI: https://…/update.json" di style.css
 * Tanpa alamat, pengecekan mati.
 *
 * Isi manifes: {"version":"1.2.0","package":"https://…/apunisa-1.2.0.zip","url":"https://…/catatan-rilis",
 *               "requires":"6.4","requires_php":"7.4","tested":"7.0"}
 * ZIP dan manifes dibuat dengan bin/build-theme.sh di folder utama proyek. Keduanya boleh diunggah ke mana saja
 * yang bisa diunduh tanpa login: rilis GitHub, folder di server prodi, atau hosting statis.
 */

defined( 'ABSPATH' ) || exit;

/** Hanya URL HTTPS tanpa kredensial yang boleh dipakai dalam rantai pembaruan. */
function apu_update_https_url( $url ) {
	if ( ! is_string( $url ) || preg_match( '/[\x00-\x1F\x7F]/', $url ) ) {
		return '';
	}
	$url   = esc_url_raw( trim( $url ), array( 'https' ) );
	$parts = $url ? wp_parse_url( $url ) : false;
	return is_array( $parts ) && ! empty( $parts['host'] ) && empty( $parts['user'] ) && empty( $parts['pass'] ) && 'https' === strtolower( $parts['scheme'] ?? '' ) ? $url : '';
}

/** Alamat manifes pembaruan, kosong bila belum dipasang. */
function apu_update_url() {
	$url = defined( 'APU_UPDATE_URL' ) ? APU_UPDATE_URL : wp_get_theme( get_template() )->get( 'UpdateURI' );
	return apu_update_https_url( $url );
}

/** Pastikan tautan paket/catatan rilis berasal dari host (dan repo GitHub) yang sama dengan manifes pembaruan. */
function apu_update_allowed_target( $target_url, $manifest_url ) {
	$target_url   = apu_update_https_url( $target_url );
	$manifest_url = apu_update_https_url( $manifest_url );
	if ( ! $target_url || ! $manifest_url ) {
		return '';
	}
	$t = wp_parse_url( $target_url );
	$m = wp_parse_url( $manifest_url );
	if ( ! is_array( $t ) || ! is_array( $m ) ) {
		return '';
	}
	$th = strtolower( $t['host'] ?? '' );
	$mh = strtolower( $m['host'] ?? '' );
	if ( ! $th || $th !== $mh || ( $t['port'] ?? null ) !== ( $m['port'] ?? null ) ) {
		return '';
	}
	if ( 'github.com' === $mh ) {
		if ( ! preg_match( '#^/([\w.-]+/[\w.-]+)/#i', (string) ( $m['path'] ?? '' ), $mm )
			|| ! preg_match( '#^/([\w.-]+/[\w.-]+)/#i', (string) ( $t['path'] ?? '' ), $tm )
			|| strtolower( $mm[1] ) !== strtolower( $tm[1] ) ) {
			return '';
		}
	}
	return $target_url;
}

/** Validasi ulang respons maupun cache lama sebelum datanya dipakai WordPress. */
function apu_update_valid_manifest( $json, $manifest_url = '' ) {
	if ( ! is_array( $json ) ) {
		return array();
	}
	$manifest_url = $manifest_url ? $manifest_url : apu_update_url();
	$package      = isset( $json['package'] ) ? apu_update_allowed_target( $json['package'], $manifest_url ) : '';
	$version      = isset( $json['version'] ) && is_string( $json['version'] ) ? trim( $json['version'] ) : '';
	if ( ! $package || ! $version || strlen( $version ) > 50 || ! preg_match( '/^\d+(?:\.\d+){1,3}(?:-[0-9A-Za-z.-]+)?$/', $version ) ) {
		return array();
	}
	return array(
		'version'      => $version,
		'package'      => $package,
		'url'          => isset( $json['url'] ) ? apu_update_allowed_target( $json['url'], $manifest_url ) : '',
		'requires'     => isset( $json['requires'] ) && is_scalar( $json['requires'] ) ? (string) $json['requires'] : '',
		'requires_php' => isset( $json['requires_php'] ) && is_scalar( $json['requires_php'] ) ? (string) $json['requires_php'] : '',
		'tested'       => isset( $json['tested'] ) && is_scalar( $json['tested'] ) ? (string) $json['tested'] : '',
	);
}

/** Manifes dari server, disimpan 6 jam (1 jam bila gagal). "Periksa lagi" di Dasbor > Pembaruan memaksa ambil ulang. */
function apu_update_manifest() {
	static $data = null;
	$url = apu_update_url();
	if ( ! $url ) {
		return array();
	}
	if ( null !== $data ) {
		return $data;
	}
	$key   = 'apu_update_' . md5( $url );
	$force = isset( $_GET['force-check'] ) && current_user_can( 'update_themes' ); // phpcs:ignore WordPress.Security.NonceVerification -- hanya memicu pembacaan ulang oleh admin.
	$data  = $force ? false : get_site_transient( $key );
	if ( false === $data ) {
		$res = wp_safe_remote_get( $url, array(
			'timeout'             => 8,
			'redirection'         => 3,
			'limit_response_size' => 131072,
			'headers'             => array( 'Accept' => 'application/json' ),
		) );
		$json = is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ? null : json_decode( wp_remote_retrieve_body( $res ), true, 32 );
		$data = apu_update_valid_manifest( $json, $url );
		set_site_transient( $key, $data, $data ? 6 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );
	} else {
		$data = apu_update_valid_manifest( $data, $url );
	}
	return $data;
}

/** Masukkan versi baru ke daftar pembaruan tema WordPress. */
add_filter( 'pre_set_site_transient_update_themes', function ( $updates ) {
	// Salinan kerja developer (ada folder .github) tidak ditawari pembaruan: paket rilis tidak memuat .github
	// dan pembaruan menimpa seluruh folder tema, termasuk perubahan yang belum di-commit.
	if ( is_dir( get_template_directory() . '/.github' ) ) {
		return $updates;
	}
	$m = apu_update_manifest();
	if ( ! $m || ! is_object( $updates ) ) {
		return $updates;
	}
	$slug = get_template();
	$item = array(
		'theme'        => $slug,
		'new_version'  => (string) $m['version'],
		'url'          => isset( $m['url'] ) ? esc_url_raw( $m['url'] ) : '',
		'package'      => esc_url_raw( $m['package'] ),
		'requires'     => isset( $m['requires'] ) ? (string) $m['requires'] : '',
		'requires_php' => isset( $m['requires_php'] ) ? (string) $m['requires_php'] : '',
		'tested'       => isset( $m['tested'] ) ? (string) $m['tested'] : '',
	);
	$newer = version_compare( $item['new_version'], wp_get_theme( $slug )->get( 'Version' ), '>' );
	unset( $updates->response[ $slug ], $updates->no_update[ $slug ] ); // tema senama di wordpress.org tidak boleh menimpa
	if ( $newer ) {
		$updates->response[ $slug ] = $item;
	} else {
		$updates->no_update[ $slug ] = $item;
	}
	return $updates;
} );

/**
 * Folder di dalam ZIP selalu dipasang sebagai folder tema yang sama (apunisa), meski ZIP-nya dari GitHub
 * bernama "apunisa-1.2.0" atau "repo-main". Tanpa ini pengaturan Sesuaikan bisa hilang karena nama tema berubah.
 */
add_filter( 'upgrader_source_selection', function ( $source, $remote, $upgrader, $extra ) {
	global $wp_filesystem;
	if ( empty( $extra['theme'] ) || get_template() !== $extra['theme'] || ! $wp_filesystem ) {
		return $source;
	}
	if ( ! $wp_filesystem->exists( trailingslashit( $source ) . 'style.css' ) ) {
		return new WP_Error( 'apu_update_zip', 'Paket pembaruan tidak berisi style.css di folder utamanya. Buat ZIP dengan bin/build-theme.sh.' );
	}
	$want = trailingslashit( $remote ) . $extra['theme'] . '/';
	if ( untrailingslashit( $source ) === untrailingslashit( $want ) ) {
		return $source;
	}
	return $wp_filesystem->move( $source, $want, true ) ? $want : new WP_Error( 'apu_update_rename', 'Folder tema di dalam paket tidak bisa diganti namanya.' );
}, 10, 4 );
