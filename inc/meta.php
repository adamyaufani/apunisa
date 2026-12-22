<?php
/**
 * Kotak isian tambahan di halaman edit tiap tipe konten.
 */
defined( 'ABSPATH' ) || exit;

/** kunci => array( label, tipe, petunjuk ) */
function apu_meta_schema() {
	$link  = 'URL lengkap, "#bagian" di beranda, atau "/halaman/".';
	$kategori = array( '' => 'Tidak ada' ) + wp_list_pluck( get_categories( array( 'hide_empty' => false ) ), 'name', 'slug' );
	return array(
		'apu_slide'     => array(
			'kicker'     => array( 'Label kecil di atas judul', 'text' ),
			'caption'    => array( 'Keterangan foto', 'text' ),
			'tombol_1'   => array( 'Tombol utama: teks', 'text' ),
			'url_1'      => array( 'Tombol utama: tautan', 'url', $link ),
			'tombol_2'   => array( 'Tombol kedua: teks', 'text' ),
			'url_2'      => array( 'Tombol kedua: tautan', 'url' ),
			'akreditasi' => array( 'Tampilkan logo akreditasi di slide ini', 'check' ),
		),
		'apu_dosen'     => array(
			'jenis'   => array( 'Jenis dosen', array( '' => 'Dosen UNISA', 'akademisi' => 'Dosen tamu: akademisi', 'praktisi' => 'Dosen tamu: pejabat dan praktisi' ) ),
			'asal'    => array( 'Asal atau jabatan (untuk dosen tamu)', 'text', 'Contoh: Universitas Gadjah Mada, atau Bupati Sleman 2016-2021. Dosen tamu cukup mengisi nama, jenis, dan kolom ini.' ),
			'bidang'  => array( 'Bidang kajian', 'text', 'Pisahkan dengan koma. Contoh: Kebijakan publik, Pelayanan publik' ),
			'jabatan' => array( 'Jabatan di prodi (opsional)', 'text', 'Yang punya jabatan tampil di templat "Pimpinan dan struktur".' ),
			'fungsional' => array( 'Jabatan fungsional', 'text', 'Contoh: Lektor' ),
			'pendidikan' => array( 'Riwayat pendidikan', 'textarea', 'Satu jenjang per baris. Contoh: S2 Administrasi Publik, Universitas Gadjah Mada (2010)' ),
			'nidn'    => array( 'NIDN (opsional)', 'text' ),
			'nip'     => array( 'NIP atau NIY (opsional)', 'text', 'Nomor induk pegawai, bukan NIK di KTP.' ),
			'email'   => array( 'Email (opsional)', 'email' ),
			'sinta'   => array( 'Tautan SINTA', 'url' ),
			'scholar' => array( 'Tautan Google Scholar', 'url' ),
			'beranda' => array( 'Tampilkan di beranda', 'check', 'Maksimal empat dosen, diurutkan dengan kolom Urutan.' ),
		),
		'apu_publikasi' => array(
			'tahun'   => array( 'Tahun terbit', 'number' ),
			'penulis' => array( 'Penulis', 'text', 'Contoh: J. Suharsa, D. A. Suryani' ),
			'jurnal'  => array( 'Nama jurnal', 'text' ),
			'volume'  => array( 'Volume dan nomor', 'text', 'Contoh: 7(2)' ),
			'url'     => array( 'Tautan artikel atau DOI', 'url' ),
		),
		'page'          => array(
			'kategori' => array( 'Kategori berita', $kategori, 'Dipakai oleh templat "Kabar per kategori" dan "PPKIP". Abaikan untuk templat lain.' ),
		),
		'apu_dokumen'   => array(
			'url'    => array( 'Tautan Google Drive', 'url', 'Cara yang disarankan, supaya hemat ruang di situs. Di Google Drive pilih Bagikan > Akses umum > "Siapa saja yang memiliki link", lalu salin tautannya ke sini. Tautan Google Dokumen, Spreadsheet, dan Slide juga bisa.' ),
			'format' => array( 'Format berkas di Google Drive', array( '' => 'PDF', 'DOCX' => 'Word (DOCX)', 'XLSX' => 'Excel (XLSX)', 'PPTX' => 'PowerPoint (PPTX)', 'ZIP' => 'ZIP' ) ),
			'berkas' => array( 'Atau unggah ke situs', 'file', 'Untuk berkas kecil saja. Bila terisi, tautan di atas diabaikan.' ),
		),
		'post'          => array(
			'banner'        => array( 'Banner desktop', 'image', '1960 x 896 piksel, teks sudah ada di gambar. Dipakai bila kategori "Highlight" dicentang. Bila kosong, beranda memakai Gambar unggulan beserta judulnya.' ),
			'banner_ponsel' => array( 'Banner ponsel (opsional)', 'image', 'Tegak, 1120 x 1680 piksel. Bila kosong, ponsel memakai banner desktop dan teksnya bisa terlalu kecil.' ),
			'tautan'        => array( 'Tautan lain (opsional)', 'url', 'Isi hanya bila banner mengarah ke halaman, bukan ke tulisan ini, misalnya "/dosen/". Tulisannya lalu tidak muncul di Kabar. Hanya tujuan lokal yang menjadi redirect otomatis; URL eksternal dipakai sebagai tautan banner saja.' ),
		),
		'apu_event'     => array(
			'acara'       => array( 'Tanggal', 'date', 'Wajib diisi. Judulnya tampil di running text sampai tanggal ini lewat.' ),
			'acara_akhir' => array( 'Sampai tanggal (opsional)', 'date', 'Untuk event lebih dari sehari.' ),
			'jam'         => array( 'Jam', 'text', 'Contoh: 09.00-12.00 WIB' ),
			'tempat'      => array( 'Tempat', 'text', 'Contoh: Hall Baroroh, atau Zoom' ),
			'daftar'      => array( 'Tautan pendaftaran (opsional)', 'url', $link ),
			'tombol'      => array( 'Teks tombol (opsional)', 'text', 'Bila kosong: Daftar event' ),
		),
		'apu_mitra'     => array(
			'ket' => array( 'Bentuk kerja sama', 'text' ),
			'url' => array( 'Situs mitra (opsional)', 'url' ),
		),
		'apu_testimoni' => array(
			'ket' => array( 'Angkatan dan tempat bekerja', 'text', 'Contoh: Alumni 2020 · Dinas Kesehatan Sleman' ),
		),
	);
}

add_action( 'add_meta_boxes', function ( $type ) {
	$schema = apu_meta_schema();
	if ( ! isset( $schema[ $type ] ) ) {
		return;
	}
	if ( 'post' === $type && ! current_user_can( 'edit_pages' ) ) {
		return; // Banner Highlight & tautan beranda dikelola Editor/Administrator, bukan Author.
	}
	add_meta_box( 'apu-detail', array( 'page' => 'Pengaturan templat', 'post' => 'Banner Highlight' )[ $type ] ?? 'Detail', 'apu_meta_box', $type, 'normal', 'high' );
} );

function apu_meta_box( $post ) {
	wp_nonce_field( 'apu_meta', 'apu_meta_nonce' );
	echo '<table class="form-table" role="presentation">';
	foreach ( apu_meta_schema()[ $post->post_type ] as $key => $f ) {
		$type = $f[1];
		$id   = "apu_meta_$key";
		$val  = get_post_meta( $post->ID, "_apu_$key", true );
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( is_array( $type ) ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">';
			foreach ( $type as $v => $l ) {
				printf( '<option value="%s"%s>%s</option>', esc_attr( $v ), selected( $val, $v, false ), esc_html( $l ) );
			}
			echo '</select>';
		} elseif ( 'check' === $type ) {
			printf( '<input type="checkbox" id="%1$s" name="%1$s" value="1"%2$s>', esc_attr( $id ), checked( $val, '1', false ) );
		} elseif ( 'image' === $type ) {
			$src = $val ? wp_get_attachment_image_url( (int) $val, 'medium' ) : '';
			printf(
				'<div class="apu-media"><img src="%s" alt="" style="display:%s;max-height:140px;margin-bottom:8px;background:#e6edf7"><input type="hidden" id="%s" name="%s" value="%s"><button type="button" class="button apu-pick">Pilih gambar</button> <button type="button" class="button-link apu-clear">Hapus</button></div>',
				esc_url( $src ), $src ? 'block' : 'none', esc_attr( $id ), esc_attr( $id ), esc_attr( $val )
			);
		} elseif ( 'file' === $type ) {
			$file = $val ? get_attached_file( (int) $val ) : '';
			printf(
				'<div class="apu-media" data-jenis="file"><p><b class="apu-nama">%s</b></p><input type="hidden" id="%s" name="%s" value="%s"><button type="button" class="button apu-pick">Pilih atau unggah berkas</button> <button type="button" class="button-link apu-clear">Hapus</button></div>',
				esc_html( $file ? basename( $file ) : 'Belum ada berkas' ), esc_attr( $id ), esc_attr( $id ), esc_attr( $val )
			);
		} elseif ( 'textarea' === $type ) {
			printf( '<textarea rows="4" class="large-text" id="%1$s" name="%1$s">%2$s</textarea>', esc_attr( $id ), esc_textarea( $val ) );
		} else {
			// Tautan memakai input teks agar "#bagian" diterima.
			printf( '<input type="%s" class="%s" id="%s" name="%s" value="%s">', 'url' === $type ? 'text' : esc_attr( $type ), 'number' === $type ? 'small-text' : 'large-text', esc_attr( $id ), esc_attr( $id ), esc_attr( $val ) );
		}
		if ( ! empty( $f[2] ) ) {
			echo '<p class="description">' . esc_html( $f[2] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

add_action( 'save_post', function ( $post_id, $post ) {
	$schema = apu_meta_schema();
	if ( ! isset( $schema[ $post->post_type ], $_POST['apu_meta_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( $_POST['apu_meta_nonce'] ), 'apu_meta' )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| wp_is_post_autosave( $post_id )
		|| wp_is_post_revision( $post_id )
		|| ! current_user_can( 'edit_post', $post_id )
		|| ( 'post' === $post->post_type && ! current_user_can( 'edit_pages' ) ) ) {
		return;
	}
	foreach ( $schema[ $post->post_type ] as $key => $f ) {
		$raw = wp_unslash( $_POST[ "apu_meta_$key" ] ?? '' ); // phpcs:ignore
		update_post_meta( $post_id, "_apu_$key", wp_slash( apu_sanitize_meta( $raw, $f[1] ) ) );
	}
}, 10, 2 );

function apu_sanitize_meta( $v, $type ) {
	if ( ! is_scalar( $v ) ) {
		return '';
	}
	if ( is_array( $type ) ) {
		return isset( $type[ $v ] ) ? $v : (string) key( $type );
	}
	switch ( $type ) {
		case 'check':
			return $v ? '1' : '';
		case 'number':
			return $v ? (string) absint( $v ) : '';
		case 'image':
			$id = absint( $v );
			return $id && wp_attachment_is_image( $id ) && current_user_can( 'edit_post', $id ) ? (string) $id : '';
		case 'file':
			$id = apu_allowed_document_id( $v );
			return $id && current_user_can( 'edit_post', $id ) ? (string) $id : '';
		case 'date':
			return apu_sanitize_date( $v );
		case 'textarea':
			return sanitize_textarea_field( $v );
		case 'email':
			return sanitize_email( $v );
		case 'url':
			return apu_sanitize_link( $v );
	}
	return sanitize_text_field( $v );
}

add_action( 'admin_enqueue_scripts', function () {
	$s = get_current_screen();
	if ( $s && 'post' === $s->base && ( 'apu_dokumen' === $s->post_type || ( 'post' === $s->post_type && current_user_can( 'edit_pages' ) ) ) ) {
		wp_enqueue_media();
		wp_enqueue_script( 'apu-admin', get_template_directory_uri() . '/assets/js/admin.js', array( 'jquery' ), APU_VERSION, true );
	}
} );

/** Petunjuk judul dan label kutipan sesuai tipe konten. */
add_filter( 'enter_title_here', function ( $t, $post ) {
	$map = array(
		'apu_dosen'     => 'Nama lengkap dengan gelar',
		'apu_event'     => 'Nama event',
		'apu_publikasi' => 'Judul artikel',
		'apu_testimoni' => 'Nama alumni',
		'apu_dokumen'   => 'Nama dokumen, misalnya Template Skripsi',
		'apu_mitra'     => 'Nama mitra',
		'apu_slide'     => 'Judul besar slide',
	);
	return $map[ $post->post_type ] ?? $t;
}, 10, 2 );

add_action( 'add_meta_boxes', function ( $type ) {
	$labels = array(
		'apu_slide'     => 'Paragraf di bawah judul',
		'apu_testimoni' => 'Isi testimoni (tanpa tanda kutip)',
		'apu_dokumen'   => 'Keterangan singkat (opsional)',
	);
	if ( isset( $labels[ $type ] ) ) {
		remove_meta_box( 'postexcerpt', $type, 'normal' );
		add_meta_box( 'apu-excerpt', $labels[ $type ], function ( $post ) {
			echo '<label class="screen-reader-text" for="excerpt">Teks</label><textarea rows="4" name="excerpt" id="excerpt" class="large-text">' . esc_textarea( $post->post_excerpt ) . '</textarea>';
		}, $type, 'normal', 'high' );
	}
}, 20 );

/** Kolom foto di daftar admin. */
foreach ( array( 'apu_slide', 'apu_dosen', 'apu_mitra' ) as $apu_type ) {
	add_filter( "manage_{$apu_type}_posts_columns", function ( $cols ) {
		return array_slice( $cols, 0, 1 ) + array( 'apu_foto' => 'Foto' ) + array_slice( $cols, 1 ) + array( 'apu_urut' => 'Urutan' );
	} );
	add_action( "manage_{$apu_type}_posts_custom_column", function ( $col, $id ) {
		if ( 'apu_foto' === $col ) {
			echo get_the_post_thumbnail( $id, array( 64, 64 ), array( 'style' => 'object-fit:contain' ) );
		} elseif ( 'apu_urut' === $col ) {
			echo (int) get_post_field( 'menu_order', $id );
		}
	}, 10, 2 );
}
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && ! $q->get( 'orderby' ) && in_array( $q->get( 'post_type' ), array( 'apu_slide', 'apu_dosen', 'apu_testimoni', 'apu_mitra', 'apu_dokumen' ), true ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'ASC' ) );
	}
} );

/** Kolom Jenis di daftar Dosen dan kolom Tanggal di daftar Event. */
add_filter( 'manage_apu_dosen_posts_columns', function ( $cols ) {
	return array_slice( $cols, 0, 3 ) + array( 'apu_jenis' => 'Jenis' ) + array_slice( $cols, 3 );
}, 20 );
add_action( 'manage_apu_dosen_posts_custom_column', function ( $col, $id ) {
	if ( 'apu_jenis' === $col ) {
		echo esc_html( apu_meta_schema()['apu_dosen']['jenis'][1][ (string) apu_meta( 'jenis', $id ) ] ?? '' );
	}
}, 10, 2 );
add_filter( 'manage_apu_event_posts_columns', function ( $cols ) {
	return array_slice( $cols, 0, 2 ) + array( 'apu_acara' => 'Tanggal event', 'apu_tempat' => 'Tempat' ) + array_slice( $cols, 2 );
} );
add_action( 'manage_apu_event_posts_custom_column', function ( $col, $id ) {
	if ( 'apu_acara' === $col ) {
		$date = apu_event_date( $id );
		echo $date ? esc_html( $date . ( apu_event_done( $id ) ? ' (selesai)' : '' ) ) : 'Belum diisi';
	} elseif ( 'apu_tempat' === $col ) {
		echo esc_html( apu_meta( 'tempat', $id ) );
	}
}, 10, 2 );
