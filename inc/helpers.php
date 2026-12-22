<?php
/**
 * Fungsi bantu untuk template.
 */
defined( 'ABSPATH' ) || exit;

/** Ubah "#bagian" dan "/halaman/" menjadi tautan yang benar dari halaman mana pun. */
function apu_url( $url ) {
	if ( ! is_scalar( $url ) ) {
		return '';
	}
	$url = trim( (string) $url );
	if ( '' === $url || preg_match( '/[\x00-\x1F\x7F\\\\]/', $url ) ) {
		return '';
	}
	if ( '#' === $url[0] ) {
		return is_front_page() ? $url : home_url( '/' . $url );
	}
	if ( '/' === $url[0] && '//' !== substr( $url, 0, 2 ) ) {
		return home_url( $url );
	}
	return $url;
}

/** URL lokal yang aman untuk redirect otomatis; tautan eksternal tetap bisa dipakai sebagai anchor. */
function apu_is_local_url( $url ) {
	$url = apu_url( $url );
	if ( '' === $url || preg_match( '/[\x00-\x1F\x7F\\\\]/', $url ) || 0 === strpos( $url, '//' ) ) {
		return false;
	}
	$parts = wp_parse_url( $url );
	if ( false === $parts || ! is_array( $parts ) || ! empty( $parts['user'] ) || ! empty( $parts['pass'] ) ) {
		return false;
	}
	if ( empty( $parts['host'] ) ) {
		return empty( $parts['scheme'] ) && ( '#' === $url[0] || '/' === $url[0] );
	}
	$home   = wp_parse_url( home_url( '/' ) );
	$scheme = strtolower( $parts['scheme'] ?? '' );
	if ( ! in_array( $scheme, array( 'http', 'https' ), true ) || strtolower( $parts['host'] ) !== strtolower( $home['host'] ?? '' ) ) {
		return false;
	}
	return ( $parts['port'] ?? null ) === ( $home['port'] ?? null );
}

function apu_pmb_url() {
	return apu_url( apu( 'pmb_url' ) );
}

/** Tautan wa.me dari nomor yang ditulis bebas, misalnya "0856 4359 3021". */
function apu_wa_url() {
	$n = preg_replace( '/\D/', '', apu( 'wa' ) );
	return $n ? 'https://wa.me/' . preg_replace( '/^0/', '62', $n ) : '';
}

function apu_news_url() {
	$id = (int) get_option( 'page_for_posts' );
	if ( $id ) {
		return get_permalink( $id );
	}
	$cat = get_category_by_slug( 'berita' );
	return $cat ? get_category_link( $cat ) : home_url( '/' );
}

/** Tombol. Tidak mencetak apa pun bila teks atau tautannya kosong. */
function apu_button( $label, $url, $class = 'btn-primary' ) {
	$url = apu_url( $url );
	if ( '' === trim( (string) $label ) || '' === $url ) {
		return;
	}
	printf( '<a class="btn %s" href="%s">%s</a>', esc_attr( $class ), esc_url( $url ), esc_html( $label ) );
}

/** Gambar dari pengaturan, atau gambar bawaan tema bila belum diganti. */
function apu_image( $key, $attr = array(), $size = 'large' ) {
	$id  = (int) apu( $key );
	$alt = $id && ! empty( $attr['alt'] ) ? get_post_meta( $id, '_wp_attachment_image_alt', true ) : '';
	if ( $alt ) { // Foto pengganti memakai teks alt miliknya sendiri.
		$attr['alt'] = $alt;
	}
	$img = $id ? wp_get_attachment_image( $id, $size, false, $attr ) : '';
	if ( $img ) {
		return $img;
	}
	foreach ( apu_schema() as $section ) {
		if ( isset( $section[1][ $key ] ) ) {
			return apu_asset_image( $section[1][ $key ][2], $attr );
		}
	}
	return '';
}

function apu_asset_image( $file, $attr = array() ) {
	if ( ! is_string( $file ) || '' === $file || false !== strpos( $file, '..' ) || false !== strpos( $file, '\\' ) ) {
		return '';
	}
	$file = ltrim( $file, '/' );
	$base = realpath( get_template_directory() . '/assets/img' );
	$path = $base ? realpath( $base . '/' . $file ) : false;
	if ( ! $path || 0 !== strpos( $path, $base . DIRECTORY_SEPARATOR ) || ! is_file( $path ) ) {
		return '';
	}
	$size = wp_getimagesize( $path );
	$attr = array_merge(
		array(
			'src'     => get_template_directory_uri() . '/assets/img/' . $file,
			'alt'     => '',
			'width'   => $size[0] ?? null,
			'height'  => $size[1] ?? null,
			'loading' => 'lazy',
		),
		$attr
	);
	$html = '<img';
	foreach ( $attr as $k => $v ) {
		$name = preg_replace( '/[^a-z0-9_-]/i', '', (string) $k );
		if ( '' !== $name && null !== $v && false !== $v ) {
			$html .= sprintf( ' %s="%s"', $name, 'src' === $name ? esc_url( $v ) : esc_attr( $v ) );
		}
	}
	return $html . '>';
}

/** Baris tidak kosong dari sebuah textarea. */
function apu_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ), 'strlen' ) );
}

function apu_meta( $key, $post = 0 ) {
	return get_post_meta( $post ? $post : get_the_ID(), "_apu_$key", true );
}

function apu_kicker( $text ) {
	if ( $text ) {
		echo '<p class="kicker">' . esc_html( $text ) . '</p>';
	}
}

/** Kategori paling spesifik: "Berita", "Headline", dan kategori bawaan hanya dipakai bila tidak ada yang lain. */
function apu_category( $post = 0 ) {
	$cats = get_the_category( $post );
	foreach ( $cats as $c ) {
		if ( ! in_array( $c->slug, array( 'berita', 'headline', 'highlight' ), true ) && (int) get_option( 'default_category' ) !== $c->term_id ) {
			return $c;
		}
	}
	return $cats ? $cats[0] : null;
}

/** Baris "Kategori · tanggal". Tanpa tautan karena sering berada di dalam tautan kartu. */
function apu_post_meta() {
	$cat = apu_category();
	echo '<p class="meta">';
	if ( $cat ) {
		echo '<b>' . esc_html( $cat->name ) . '</b> · ';
	}
	printf( '<time datetime="%s">%s</time></p>', esc_attr( get_the_date( 'c' ) ), esc_html( get_the_date( 'j F Y' ) ) );
}

/** Daftar konten terbitan sesuai urutan yang diatur editor. */
function apu_items( $type, $limit = -1, $args = array() ) {
	return new WP_Query( array_merge( array(
		'post_type'      => $type,
		'post_status'    => 'publish',
		'has_password'   => false,
		'posts_per_page' => $limit,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
		'no_found_rows'  => true,
	), $args ) );
}

function apu_icon( $name ) {
	$paths = array(
		'kesehatan' => '<path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/>',
		'perisai'   => '<path d="M12 3l8 4v5c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V7l8-4z"/>',
		'gedung'    => '<path d="M3 21h18M5 21V10l7-5 7 5v11M9 21v-6h6v6"/>',
		'dunia'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z"/>',
		'orang'     => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.5-3.6 3-5.5 6.5-5.5s6 1.9 6.5 5.5M16 4.800a3.500 3.500 0 010 6.400M18 14.800c2 .8 3.200 2.500 3.500 5.200"/>',
		'buku'      => '<path d="M12 6.500C10 5 7 4.500 3 4.500v14c4 0 7 .5 9 2 2-1.500 5-2 9-2v-14c-4 0-7 .5-9 2zM12 6.500v14"/>',
		'panah'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'kiri'      => '<path d="M15 6l-6 6 6 6"/>',
		'kanan'     => '<path d="M9 6l6 6-6 6"/>',
		'folder'    => '<path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>',
		'kalender'  => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'penulis'   => '<circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c.8-4 3.700-6 7.500-6s6.700 2 7.500 6"/>',
	);
	return '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( $paths[ $name ] ?? '' ) . '</svg>';
}

/**
 * Nama penulis tulisan. Akun yang Nama tampilannya masih sama dengan nama login (misalnya "admin")
 * ditulis "Tim <nama prodi>", supaya nama login tidak terlihat publik (arsip penulis juga ditutup di seo.php).
 */
function apu_author_name( $post = null ) {
	$user = get_userdata( (int) get_post_field( 'post_author', $post ) );
	if ( ! $user || '' === trim( $user->display_name ) || $user->display_name === $user->user_login ) {
		return 'Tim ' . apu( 'brand_judul' );
	}
	return $user->display_name;
}

/** Merek di header dan footer. */
function apu_brand( $logo_key ) {
	?>
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo apu_image( $logo_key, array( 'class' => 'uni-logo', 'alt' => "Universitas 'Aisyiyah Yogyakarta", 'loading' => false ), 'medium' ); // phpcs:ignore ?><span class="brand-div" aria-hidden="true"></span><span><b><?php echo esc_html( apu( 'brand_judul' ) ); ?></b><small><?php echo esc_html( apu( 'brand_sub' ) ); ?></small></span></a>
	<?php
}

/** ID halaman terbitan yang memakai page-templates/template-{nama}.php, atau 0. */
function apu_page_id( $name ) {
	static $found = array();
	if ( ! isset( $found[ $name ] ) ) {
		$ids            = get_posts( array( 'post_type' => 'page', 'meta_key' => '_wp_page_template', 'meta_value' => "page-templates/template-$name.php", 'posts_per_page' => 1, 'orderby' => 'ID', 'order' => 'ASC', 'fields' => 'ids' ) );
		$found[ $name ] = $ids ? (int) $ids[0] : 0;
	}
	return $found[ $name ];
}

function apu_page_url( $name ) {
	$id = apu_page_id( $name );
	return $id ? get_permalink( $id ) : '';
}

/** Gelombang pendaftaran yang akan atau sedang dibuka; null bila sudah lewat atau belum diisi. */
function apu_wave() {
	$a     = apu_sanitize_date( apu( 'pmb_mulai' ) );
	$b     = apu_sanitize_date( apu( 'pmb_selesai' ) );
	$today = current_time( 'Y-m-d' );
	if ( ! $a || ! $b || $b < $today ) {
		return null;
	}
	return array( 'status' => $a > $today ? 'Segera dibuka' : 'Sedang dibuka', 'date' => apu_date_range( $a, $b ) );
}

/** Tautan semua tombol "Daftar": halaman pendaftaran prodi bila ada. Di halaman itu sendiri (atau bila belum ada) langsung ke PMB. */
function apu_daftar_url() {
	return apu_page_url( 'daftar' ) && ! is_page( apu_page_id( 'daftar' ) ) ? apu_page_url( 'daftar' ) : apu( 'pmb_url' );
}

/**
 * Isi dari editor halaman. Bila kosong tidak mencetak apa pun,
 * kecuali $required: pengunjung mendapat keterangan dan editor mendapat tautan untuk mengisinya.
 */
function apu_page_content( $required = false ) {
	if ( '' !== trim( get_the_content() ) ) {
		echo '<div class="wrap entry">';
		the_content();
		wp_link_pages( array( 'before' => '<nav class="page-links" aria-label="Bagian halaman">Halaman: ', 'after' => '</nav>' ) );
		echo '</div>';
	} elseif ( $required ) {
		echo '<div class="wrap entry"><p>Informasi di halaman ini sedang disiapkan.';
		if ( apu_wa_url() ) {
			echo ' Untuk sementara, tanyakan langsung ke <a href="' . esc_url( apu_wa_url() ) . '">admin prodi lewat WhatsApp</a>.';
		}
		echo '</p>';
		edit_post_link( 'Isi halaman ini', '<p>', '</p>' );
		echo '</div>';
	}
}

/** Subhalaman langsung dari sebuah halaman, sesuai kolom Urutan. */
function apu_children( $parent ) {
	return $parent ? get_pages( array( 'parent' => $parent, 'sort_column' => 'menu_order,post_title' ) ) : array();
}

/** Tutup kolom isi yang dibuka page-head.php, lalu tampilkan sidebar halaman terkait. Aman dipanggil berulang. */
function apu_page_end() {
	if ( empty( $GLOBALS['apu_side'] ) ) {
		return;
	}
	$side = $GLOBALS['apu_side'];
	unset( $GLOBALS['apu_side'] );
	$title = get_the_title( $side['parent'] );
	echo '</div><nav class="side-nav" aria-label="' . esc_attr( "Bagian $title" ) . '"><p><a href="' . esc_url( get_permalink( $side['parent'] ) ) . '">' . esc_html( $title ) . '</a></p><ul>';
	foreach ( $side['kin'] as $k ) {
		printf( '<li><a href="%s"%s>%s</a></li>', esc_url( get_permalink( $k ) ), $side['id'] === $k->ID ? ' aria-current="page"' : '', esc_html( get_the_title( $k ) ) );
	}
	echo '</ul></nav></div>';
}

/**
 * Publikasi yang kolom Penulisnya memuat nama dosen ini, baik ditulis lengkap maupun disingkat ("D. A. Suryani").
 */
function apu_dosen_pubs( $title ) {
	static $all = null;
	$head  = strtok( (string) $title, ',' );
	$name  = false !== $head ? trim( (string) preg_replace( '/\b(Prof|Dr|Drs|Dra|Ir|H|Hj)\.\s*/', '', $head ) ) : '';
	$words = $name ? array_values( array_filter( (array) preg_split( '/\s+/', $name ), 'strlen' ) ) : array();
	$last  = array_pop( $words );
	if ( ! $name || ! $last ) {
		return array();
	}
	$short = '';
	foreach ( $words ? $words : array( $last ) as $w ) {
		$short .= preg_quote( mb_substr( $w, 0, 1 ), '/' ) . '\.?\s*';
	}
	$re = '/(?:^|[,;&]\s*|\bdan\s+)(?:' . preg_quote( $name, '/' ) . '|' . $short . preg_quote( $last, '/' ) . ')\s*(?:$|[,;&]|\bdan\b)/iu';
	if ( null === $all ) {
		$all = apu_items( 'apu_publikasi', -1, apu_pub_order() )->posts;
	}
	return array_values( array_filter( $all, function ( $p ) use ( $re ) {
		return 1 === preg_match( $re, (string) apu_meta( 'penulis', $p->ID ) );
	} ) );
}

/** ID attachment dokumen publik yang valid; HTML, SVG, script, dan ID non-attachment ditolak. */
function apu_allowed_document_id( $id ) {
	$id = absint( $id );
	if ( ! $id || 'attachment' !== get_post_type( $id ) ) {
		return 0;
	}
	$path = get_attached_file( $id );
	$ext  = $path ? strtolower( pathinfo( $path, PATHINFO_EXTENSION ) ) : '';
	$ok   = array( 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar', 'odt', 'ods', 'odp', 'txt', 'csv' );
	return $path && is_file( $path ) && in_array( $ext, $ok, true ) ? $id : 0;
}

/** Dokumen unduhan per jenis, urut sesuai nama jenis: array( jenis => array( dokumen ) ). */
function apu_dokumen_groups() {
	$groups = array();
	foreach ( apu_items( 'apu_dokumen', -1, array( 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) )->posts as $p ) {
		if ( post_password_required( $p ) ) {
			continue;
		}
		$file = apu_allowed_document_id( apu_meta( 'berkas', $p->ID ) );
		$path = $file ? get_attached_file( $file ) : '';
		$has  = (bool) $file;
		$url  = $has ? wp_get_attachment_url( $file ) : apu_url( apu_meta( 'url', $p->ID ) );
		if ( ! $url ) {
			continue;
		}
		$drive = $has ? null : apu_drive( $url );
		$ext   = $drive ? ( $drive['type'] ? $drive['type'] : ( apu_meta( 'format', $p->ID ) ? apu_meta( 'format', $p->ID ) : 'PDF' ) ) : strtoupper( pathinfo( $has ? $path : (string) wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
		$term  = get_the_terms( $p, 'apu_jenis' );
		$name  = $term && ! is_wp_error( $term ) ? $term[0]->name : 'Dokumen lainnya';
		$bytes = $has ? @filesize( $path ) : false;
		$groups[ $name ][] = array(
			'title'    => get_the_title( $p ),
			'desc'     => $p->post_excerpt,
			'view'     => $url,
			'url'      => $drive ? $drive['download'] : $url,
			'local'    => $has,
			'download' => $has || $drive,
			'type'     => in_array( $ext, array( 'PDF', 'DOC', 'DOCX', 'XLS', 'XLSX', 'PPT', 'PPTX', 'ZIP', 'RAR', 'ODT' ), true ) ? $ext : 'WEB',
			'size'     => false !== $bytes ? size_format( $bytes, 1 ) : ( $drive ? 'Google Drive' : '' ),
			'date'     => get_the_modified_date( 'j F Y', $p ),
		);
	}
	uksort( $groups, function ( $a, $b ) {
		return array( 'Dokumen lainnya' === $a, $a ) <=> array( 'Dokumen lainnya' === $b, $b );
	} );
	return $groups;
}

function apu_event_date( $id ) {
	return apu_date_range( apu_meta( 'acara', $id ), apu_meta( 'acara_akhir', $id ) );
}

/** Rentang tanggal Y-m-d, misalnya "14 Januari 2027" atau "3–5 Februari 2027". */
function apu_date_range( $a, $b = '' ) {
	$a = apu_sanitize_date( $a );
	$b = apu_sanitize_date( $b );
	if ( ! $a ) {
		return '';
	}
	$ta = strtotime( $a . ' 12:00 UTC' );
	$f  = function ( $fmt, $t ) {
		return wp_date( $fmt, $t, new DateTimeZone( 'UTC' ) );
	};
	if ( ! $b || $b <= $a ) {
		return $f( 'j F Y', $ta );
	}
	$tb = strtotime( $b . ' 12:00 UTC' );
	return $f( substr( $a, 0, 7 ) === substr( $b, 0, 7 ) ? 'j' : ( substr( $a, 0, 4 ) === substr( $b, 0, 4 ) ? 'j F' : 'j F Y' ), $ta ) . '–' . $f( 'j F Y', $tb );
}

/** Tanggal pendek untuk kotak tanggal: array( '14', 'Jan 2027' ). */
function apu_event_day( $id ) {
	$a = apu_sanitize_date( apu_meta( 'acara', $id ) );
	$t = $a ? strtotime( $a . ' 12:00 UTC' ) : 0;
	$z = new DateTimeZone( 'UTC' );
	return $t ? array( wp_date( 'j', $t, $z ), wp_date( 'M Y', $t, $z ) ) : array( '', '' );
}

function apu_event_done( $id ) {
	$a    = apu_sanitize_date( apu_meta( 'acara', $id ) );
	$b    = apu_sanitize_date( apu_meta( 'acara_akhir', $id ) );
	$last = max( $a, $b );
	return $last && $last < current_time( 'Y-m-d' );
}

/** Event 'datang' (terdekat dulu, termasuk yang sedang berlangsung) atau 'selesai' (terbaru dulu). */
function apu_event_query( $kind, $limit = -1, $paged = 1 ) {
	$today = current_time( 'Y-m-d' );
	$soon  = 'datang' === $kind;
	return apu_items( 'apu_event', $limit, array(
		'paged'         => $paged,
		'no_found_rows' => $limit < 0,
		'meta_key'      => '_apu_acara',
		'orderby'       => 'meta_value',
		'order'         => $soon ? 'ASC' : 'DESC',
		'meta_query'    => array(
			array( 'key' => '_apu_acara', 'value' => '', 'compare' => '!=' ),
			$soon ? array(
				'relation' => 'OR',
				array( 'key' => '_apu_acara', 'value' => $today, 'compare' => '>=' ),
				array( 'key' => '_apu_acara_akhir', 'value' => $today, 'compare' => '>=' ),
			) : array(
				'relation' => 'AND',
				array( 'key' => '_apu_acara', 'value' => $today, 'compare' => '<' ),
				array(
					'relation' => 'OR',
					array( 'key' => '_apu_acara_akhir', 'value' => $today, 'compare' => '<' ),
					array( 'key' => '_apu_acara_akhir', 'compare' => 'NOT EXISTS' ),
				),
			),
		),
	) );
}

/** Dosen 'tetap' (UNISA) atau 'tamu', sesuai kolom Urutan. */
function apu_dosen_list( $kind = 'tetap' ) {
	$all = apu_items( 'apu_dosen', -1, array( 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) )->posts;
	return array_values( array_filter( $all, function ( $p ) use ( $kind ) {
		return ( '' !== (string) apu_meta( 'jenis', $p->ID ) ) === ( 'tamu' === $kind );
	} ) );
}

/** Tulisan yang hanya menjadi banner Highlight (kolom "Tautan lain" terisi): tidak ikut daftar kabar. */
function apu_banner_only_ids() {
	static $ids = null;
	if ( null === $ids ) {
		global $wpdb;
		$ids = array_map( 'intval', $wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM $wpdb->postmeta WHERE meta_key = %s AND meta_value != %s", '_apu_tautan', '' ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
	return $ids;
}

/**
 * Ubah tautan berbagi Google Drive/Dokumen menjadi tautan unduh langsung.
 * Mengembalikan null bila bukan berkas Google (misalnya tautan folder); 'type' kosong berarti formatnya tidak terlihat dari tautan.
 */
function apu_drive( $url ) {
	if ( preg_match( '#^https?://docs\.google\.com/(document|spreadsheets|presentation)/(?:u/\d+/)?d/([\w-]{20,})#', $url, $m ) ) {
		$map = array(
			'document'     => array( 'DOCX', 'export?format=docx' ),
			'spreadsheets' => array( 'XLSX', 'export?format=xlsx' ),
			'presentation' => array( 'PPTX', 'export/pptx' ),
		);
		return array( 'type' => $map[ $m[1] ][0], 'download' => "https://docs.google.com/$m[1]/d/$m[2]/" . $map[ $m[1] ][1] );
	}
	if ( preg_match( '#^https?://drive\.google\.com/(?:file/(?:u/\d+/)?d/|(?:open|uc)\?(?:[^\#]*&)?id=)([\w-]{20,})#', $url, $m ) ) {
		return array( 'type' => '', 'download' => "https://drive.google.com/uc?export=download&id=$m[1]" );
	}
	return null;
}
