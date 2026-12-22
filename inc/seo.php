<?php
/**
 * SEO tanpa plugin: meta deskripsi, Open Graph, ikon situs, dan data terstruktur schema.org (JSON-LD).
 * Meta dan JSON-LD dilewati bila plugin SEO aktif, supaya tidak dobel. Ikon dan penutupan data penulis tetap berlaku.
 */
defined( 'ABSPATH' ) || exit;

function apu_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/** URL gambar dari isian Sesuaikan: lampiran yang diunggah, atau berkas bawaannya di assets/img. */
function apu_image_url( $key, $size = 'full' ) {
	$id  = (int) apu( $key );
	$url = $id ? wp_get_attachment_image_url( $id, $size ) : '';
	if ( $url ) {
		return $url;
	}
	foreach ( apu_schema() as $section ) {
		if ( ! empty( $section[1][ $key ][2] ) && is_file( get_template_directory() . '/assets/img/' . $section[1][ $key ][2] ) ) {
			return get_template_directory_uri() . '/assets/img/' . $section[1][ $key ][2];
		}
	}
	return '';
}

/** Nomor lokal seperti "(0274) 4469199" menjadi "+622744469199". */
function apu_intl_phone( $n ) {
	$n = preg_replace( '/\D/', '', (string) $n );
	return $n ? '+' . preg_replace( '/^0/', '62', $n ) : '';
}

/** Alamat halaman ini untuk og:url dan JSON-LD; kosong untuk halaman yang tidak perlu diindeks. */
function apu_seo_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return wp_get_canonical_url();
	}
	if ( is_home() ) {
		return apu_news_url();
	}
	if ( is_category() ) {
		return get_category_link( get_queried_object_id() );
	}
	return '';
}

/** Deskripsi untuk Google, paling panjang 160 karakter. */
function apu_seo_desc() {
	$id = get_queried_object_id();
	$d  = '';
	if ( is_singular( 'apu_dosen' ) && ! post_password_required( $id ) ) {
		$role  = apu_meta( 'jabatan', $id ) ? apu_meta( 'jabatan', $id ) : apu_meta( 'fungsional', $id );
		$d     = get_the_title( $id ) . ( $role ? ", $role" : '' ) . '. Dosen ' . get_bloginfo( 'name' ) . '.';
		$field = apu_meta( 'bidang', $id );
		$d    .= $field ? " Bidang kajian: $field." : '';
	} elseif ( is_singular() && ! is_front_page() && ! post_password_required( $id ) ) {
		$d = get_the_excerpt( $id );
	} elseif ( is_category() ) {
		$d = category_description();
	}
	$d = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( html_entity_decode( (string) $d, ENT_QUOTES, 'UTF-8' ) ) ) );
	$d = $d ? $d : apu( 'meta_desc' );
	if ( mb_strlen( $d ) <= 160 ) {
		return $d;
	}
	$cut = mb_substr( $d, 0, 158 ); // Potong di batas kata, bukan di tengah kata.
	$sp  = mb_strrpos( $cut, ' ' );
	return rtrim( $sp > 100 ? mb_substr( $cut, 0, $sp ) : $cut, ' ,.;:–-' ) . '…';
}

function apu_seo_image() {
	return apu_seo_image_data()[0];
}

/**
 * Gambar kartu share: [url, lebar, tinggi, alt]. Gambar unggulan tulisan, atau gambar share di Sesuaikan.
 * Lebar dan tinggi ditulis supaya WhatsApp dan Facebook langsung menampilkan thumbnail pada share pertama.
 */
function apu_seo_image_data() {
	$id    = get_queried_object_id();
	$thumb = is_singular() && ! is_front_page() && ! post_password_required( $id ) ? get_post_thumbnail_id( $id ) : 0;
	$src   = $thumb ? wp_get_attachment_image_src( $thumb, 'large' ) : false;
	if ( $src ) {
		$alt = get_post_meta( $thumb, '_wp_attachment_image_alt', true );
		return array( $src[0], $src[1], $src[2], $alt ? $alt : wp_strip_all_tags( get_the_title( $id ) ) );
	}
	$own = (int) apu( 'share_img' );
	$src = $own ? wp_get_attachment_image_src( $own, 'full' ) : false;
	if ( $src ) {
		return array( $src[0], $src[1], $src[2], get_bloginfo( 'name' ) );
	}
	return array( get_template_directory_uri() . '/assets/img/share.jpg', 1200, 630, get_bloginfo( 'name' ) );
}

/** Meta dasar dan Open Graph. */
add_action( 'wp_head', function () {
	if ( apu_seo_plugin() ) {
		return;
	}
	$id   = get_queried_object_id();
	$desc = apu_seo_desc();
	$url  = apu_seo_url();
	$img  = apu_seo_image_data();
	$meta = array(
		'og:locale'      => 'id_ID',
		'og:site_name'   => get_bloginfo( 'name' ),
		'og:title'       => wp_get_document_title(),
		'og:description' => $desc,
		'og:url'         => $url,
		'og:image'       => $img[0],
		'og:image:width'  => $img[1],
		'og:image:height' => $img[2],
		'og:image:alt'    => $img[3],
		'og:type'        => is_singular( 'post' ) ? 'article' : ( is_singular( 'apu_dosen' ) ? 'profile' : 'website' ),
	);
	if ( is_singular( 'post' ) ) {
		$meta['article:published_time'] = get_the_date( 'c', $id );
		$meta['article:modified_time']  = get_the_modified_date( 'c', $id );
	}
	printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $desc ) );
	foreach ( array_filter( $meta ) as $k => $v ) {
		printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $k ), in_array( $k, array( 'og:url', 'og:image' ), true ) ? esc_url( $v ) : esc_attr( $v ) );
	}
	echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
}, 5 );

/* ---------- Data terstruktur schema.org ---------- */

/** Prodi sebagai organisasi pendidikan di bawah UNISA. Versi pendek dipakai untuk merujuknya dari node lain. */
function apu_schema_org( $full = false ) {
	$home = home_url( '/' );
	$org  = array( '@type' => 'EducationalOrganization', '@id' => $home . '#prodi', 'name' => get_bloginfo( 'name' ), 'url' => $home );
	if ( ! $full ) {
		return $org;
	}
	$addr = trim( preg_replace( '/\s+/', ' ', apu( 'alamat' ) ) );
	preg_match( '/\b(\d{5})\b/', $addr, $zip );
	$logo = apu_image_url( 'logo' );
	return $org + array_filter( array(
		'alternateName'      => apu( 'copyright' ),
		'description'        => apu( 'meta_desc' ),
		'logo'               => $logo ? array( '@type' => 'ImageObject', 'url' => $logo ) : '',
		'image'              => get_template_directory_uri() . '/assets/img/hero-desatech.jpg',
		'telephone'          => apu_intl_phone( apu( 'telepon' ) ),
		'address'            => $addr ? array_filter( array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => trim( preg_replace( '/,?\s*\b\d{5}\b/', '', $addr ), ' ,' ),
			'addressRegion'   => 'Daerah Istimewa Yogyakarta',
			'postalCode'      => $zip[1] ?? '',
			'addressCountry'  => 'ID',
		) ) : '',
		'contactPoint'       => apu( 'wa' ) ? array( '@type' => 'ContactPoint', 'contactType' => 'admissions', 'telephone' => apu_intl_phone( apu( 'wa' ) ), 'availableLanguage' => 'id' ) : '',
		'award'              => trim( apu( 'akre_judul' ) . ( apu( 'akre_ket' ) ? ' (' . apu( 'akre_ket' ) . ')' : '' ) ),
		'sameAs'             => array_values( array_filter( array( apu( 'instagram' ), apu( 'facebook' ), apu( 'youtube' ) ) ) ),
		'parentOrganization' => array( '@type' => 'CollegeOrUniversity', 'name' => "Universitas 'Aisyiyah Yogyakarta", 'url' => 'https://www.unisayogya.ac.id/' ),
	) );
}

/** Jejak halaman: Beranda > induk > halaman ini. */
function apu_schema_crumbs() {
	$id    = get_queried_object_id();
	$trail = array();
	$chain = function ( $page ) use ( &$trail ) {
		foreach ( array_reverse( array_merge( array( $page ), get_post_ancestors( $page ) ) ) as $p ) {
			$trail[] = array( get_the_title( $p ), get_permalink( $p ) );
		}
	};
	if ( is_singular( 'apu_dosen' ) && apu_page_id( 'dosen' ) ) {
		$chain( apu_page_id( 'dosen' ) );
	} elseif ( is_singular( 'apu_event' ) && apu_page_id( 'event' ) ) {
		$chain( apu_page_id( 'event' ) );
	} elseif ( is_singular( 'post' ) && get_option( 'page_for_posts' ) ) {
		$chain( (int) get_option( 'page_for_posts' ) );
	}
	if ( is_page() ) {
		$chain( $id );
	} elseif ( is_singular() || is_category() ) {
		$trail[] = array( is_category() ? single_cat_title( '', false ) : get_the_title( $id ), apu_seo_url() );
	} elseif ( is_home() ) {
		$chain( $id );
	}
	if ( ! $trail ) {
		return array();
	}
	array_unshift( $trail, array( 'Beranda', home_url( '/' ) ) );
	$items = array();
	foreach ( $trail as $i => $t ) {
		$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => wp_strip_all_tags( $t[0] ), 'item' => $t[1] );
	}
	return array( '@type' => 'BreadcrumbList', '@id' => apu_seo_url() . '#breadcrumb', 'itemListElement' => $items );
}

/** Jam bebas seperti "09.00-12.00 WIB" menjadi tanggal ISO dengan zona waktu situs. */
function apu_schema_time( $date, $time ) {
	if ( ! $time ) {
		return $date;
	}
	$dt = date_create( "$date {$time[1]}:{$time[2]}:00", wp_timezone() );
	return $dt ? $dt->format( 'c' ) : $date;
}

function apu_schema_event( $id, $url ) {
	$start = apu_sanitize_date( apu_meta( 'acara', $id ) );
	if ( ! $start ) {
		return array();
	}
	$end = apu_sanitize_date( apu_meta( 'acara_akhir', $id ) );
	preg_match_all( '/(\d{1,2})[.:](\d{2})/', (string) apu_meta( 'jam', $id ), $t, PREG_SET_ORDER );
	$place  = trim( (string) apu_meta( 'tempat', $id ) );
	$online = $place && preg_match( '/zoom|google meet|meet\.google|youtube|daring|online|webinar/i', $place );
	$link   = apu_url( apu_meta( 'daftar', $id ) );
	$event  = array(
		'@type'               => 'Event',
		'@id'                 => $url . '#event',
		'name'                => get_the_title( $id ),
		'url'                 => $url,
		'description'         => apu_seo_desc(),
		'image'               => array( apu_seo_image() ),
		'startDate'           => apu_schema_time( $start, $t[0] ?? null ),
		'endDate'             => isset( $t[1] ) || $end ? apu_schema_time( $end ? $end : $start, $t[1] ?? null ) : '',
		'eventStatus'         => 'https://schema.org/EventScheduled',
		'eventAttendanceMode' => 'https://schema.org/' . ( $online ? 'Online' : 'Offline' ) . 'EventAttendanceMode',
		'location'            => $online
			? array( '@type' => 'VirtualLocation', 'name' => $place, 'url' => $link ? $link : $url )
			: array( '@type' => 'Place', 'name' => $place ? $place : "Kampus Terpadu Universitas 'Aisyiyah Yogyakarta", 'address' => apu_schema_org( true )['address'] ?? apu( 'alamat' ) ),
		'organizer'           => apu_schema_org(),
	);
	return array_filter( $event );
}

function apu_schema_graph() {
	$home  = home_url( '/' );
	$url   = apu_seo_url();
	$id    = get_queried_object_id();
	$org   = apu_schema_org();
	$graph = array(
		apu_schema_org( true ),
		array( '@type' => 'WebSite', '@id' => $home . '#website', 'url' => $home, 'name' => get_bloginfo( 'name' ), 'inLanguage' => 'id-ID', 'publisher' => $org ),
	);
	if ( ! $url ) {
		return $graph;
	}
	$type = 'WebPage';
	if ( is_singular( 'apu_dosen' ) ) {
		$type = 'ProfilePage';
	} elseif ( is_page_template( 'page-templates/template-kontak.php' ) ) {
		$type = 'ContactPage';
	} elseif ( is_home() || is_category() ) {
		$type = 'CollectionPage';
	}
	$crumbs = is_front_page() ? array() : apu_schema_crumbs();
	$page   = array_filter( array(
		'@type'       => $type,
		'@id'         => $url . '#webpage',
		'url'         => $url,
		'name'        => wp_get_document_title(),
		'description' => apu_seo_desc(),
		'isPartOf'    => array( '@id' => $home . '#website' ),
		'about'       => is_front_page() ? $org : '',
		'inLanguage'  => 'id-ID',
		'breadcrumb'  => $crumbs ? array( '@id' => $crumbs['@id'] ) : '',
	) );
	$graph[] = &$page;
	if ( $crumbs ) {
		$graph[] = $crumbs;
	}

	// Program studi: di beranda dan halaman Pendaftaran.
	if ( is_front_page() || is_page_template( 'page-templates/template-daftar.php' ) ) {
		$graph[] = array(
			'@type'                        => 'EducationalOccupationalProgram',
			'@id'                          => $home . '#program',
			'name'                         => 'S1 Administrasi Publik',
			'url'                          => $home,
			'description'                  => apu( 'meta_desc' ),
			'provider'                     => $org,
			'educationalCredentialAwarded' => 'Sarjana Administrasi Publik (S.A.P.)',
			'inLanguage'                   => 'id',
			'sameAs'                       => apu_daftar_url(),
		);
	}

	if ( is_singular( 'apu_dosen' ) ) {
		$sinta   = apu_meta( 'sinta', $id );
		$scholar = apu_meta( 'scholar', $id );
		$person  = array_filter( array(
			'@type'      => 'Person',
			'@id'        => $url . '#person',
			'name'       => get_the_title( $id ),
			'url'        => $url,
			'image'      => get_the_post_thumbnail_url( $id, 'large' ),
			'jobTitle'   => apu_meta( 'jabatan', $id ) ? apu_meta( 'jabatan', $id ) : apu_meta( 'fungsional', $id ),
			'email'      => apu_meta( 'email', $id ),
			'knowsAbout' => array_values( array_filter( array_map( 'trim', explode( ',', (string) apu_meta( 'bidang', $id ) ) ) ) ),
			'worksFor'   => $org,
			'sameAs'     => array_values( array_filter( array( $sinta, $scholar ) ) ),
		) );
		$graph[]            = $person;
		$page['mainEntity'] = array( '@id' => $person['@id'] );
	} elseif ( is_singular( 'apu_event' ) ) {
		$event = apu_schema_event( $id, $url );
		if ( $event ) {
			$graph[]            = $event;
			$page['mainEntity'] = array( '@id' => $event['@id'] );
		}
	} elseif ( is_singular( 'post' ) && ! post_password_required( $id ) ) {
		$cat     = apu_category( $id );
		$graph[] = array_filter( array(
			'@type'            => 'NewsArticle',
			'@id'              => $url . '#article',
			'headline'         => mb_substr( wp_strip_all_tags( get_the_title( $id ) ), 0, 110 ),
			'description'      => apu_seo_desc(),
			'image'            => array( apu_seo_image() ),
			'datePublished'    => get_the_date( 'c', $id ),
			'dateModified'     => get_the_modified_date( 'c', $id ),
			'author'           => $org,
			'publisher'        => $org,
			'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
			'articleSection'   => $cat ? $cat->name : '',
			'inLanguage'       => 'id-ID',
		) );
	}
	unset( $page );
	return $graph;
}

add_action( 'wp_head', function () {
	if ( apu_seo_plugin() || is_404() || is_search() || post_password_required() ) {
		return;
	}
	// JSON_HEX_TAG mencegah teks berisi "</script>" menutup tag lebih awal.
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => apu_schema_graph() ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_HEX_APOS ) . "</script>\n";
}, 20 );

/* ---------- Ikon situs ---------- */

/** Ikon dari lambang UNISA di tema, selama Ikon Situs di Sesuaikan > Identitas Situs belum diisi. Juga melayani /favicon.ico. */
add_filter( 'get_site_icon_url', function ( $url, $size ) {
	if ( $url ) {
		return $url;
	}
	$file = $size <= 64 ? 'favicon-32.png' : ( 180 === (int) $size ? 'apple-touch-icon.png' : 'icon.png' );
	$path = get_template_directory() . "/assets/img/$file";
	// Nomor versi memaksa browser mengambil ikon baru, bukan "tanpa ikon" yang tersimpan di cache.
	return get_template_directory_uri() . "/assets/img/$file?v=" . ( is_file( $path ) ? filemtime( $path ) : APU_VERSION );
}, 10, 2 );

/* ---------- Data penulis tidak dibuka ke publik ---------- */

// Berita ditulis atas nama prodi; arsip penulis hanya membuka nama login admin.
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

add_action( 'template_redirect', function () {
	// Selalu kembalikan 404 seragam untuk permintaan arsip penulis (ada maupun tidak ada), sehingga tidak bisa dipakai enumerasi username.
	$has_author_param = isset( $_GET['author'] ) || '' !== (string) get_query_var( 'author' ) || '' !== (string) get_query_var( 'author_name' ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( is_author() || $has_author_param ) {
		global $wp_query;
		remove_action( 'template_redirect', 'redirect_canonical' );
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}, 1 ); // Sebelum redirect_canonical, yang membuka nama login lewat ?author=1.

add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! current_user_can( 'edit_posts' ) ) {
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
	}
	return $endpoints;
} );

add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );

// Komentar ditutup, jadi umpan komentar tidak perlu diiklankan.
add_filter( 'feed_links_show_comments_feed', '__return_false' );
