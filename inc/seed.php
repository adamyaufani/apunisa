<?php
/**
 * Halaman Tampilan > Tema AP UNISA: panduan singkat dan tombol pengisi konten awal.
 * Pengisian aman diulang: tipe konten, menu, dan halaman yang sudah ada tidak disentuh.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_theme_page( 'Tema AP UNISA', 'Tema AP UNISA', 'edit_theme_options', 'apunisa', 'apu_guide_page' );
} );

add_action( 'admin_notices', function () {
	$s = get_current_screen();
	if ( $s && 'themes' === $s->id && current_user_can( 'edit_theme_options' ) && ! get_option( 'apu_seeded' ) ) {
		printf( '<div class="notice notice-info"><p>Tema AP UNISA aktif. <a href="%s">Isi konten awal dan baca panduannya</a>.</p></div>', esc_url( admin_url( 'themes.php?page=apunisa' ) ) );
	}
} );

add_action( 'admin_post_apu_seed', function () {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( 'Anda tidak punya izin untuk melakukan ini.', '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'apu_seed' );
	apu_seed();
	wp_safe_redirect( admin_url( 'themes.php?page=apunisa&selesai=1' ) );
	exit;
} );

function apu_guide_page() {
	$rows = array(
		array( 'Slide besar di atas beranda', 'edit.php?post_type=apu_slide', 'Slide Hero' ),
		array( 'Carousel Highlight', 'edit.php?category_name=highlight', 'Pos. Centang kategori Highlight, lalu isi kotak Banner Highlight' ),
		array( 'Berita dan prestasi', 'edit.php', 'Pos. Centang "Lekatkan ke atas blog" untuk menjadikannya kabar utama di beranda' ),
		array( 'Event dan running text', 'edit.php?post_type=apu_event', 'Event. Isi tanggalnya; judulnya tampil di running text sampai tanggal itu lewat' ),
		array( 'Dokumen unduhan (template skripsi, panduan, formulir)', 'edit.php?post_type=apu_dokumen', 'Dokumen. Tampil di halaman dengan templat "Unduhan dokumen"' ),
		array( 'Dosen', 'edit.php?post_type=apu_dosen', 'Dosen. Untuk dosen tamu, pilih jenisnya lalu isi asal atau jabatan' ),
		array( 'Publikasi jurnal', 'edit.php?post_type=apu_publikasi', 'Publikasi' ),
		array( 'Kata alumni', 'edit.php?post_type=apu_testimoni', 'Testimoni Alumni' ),
		array( 'Logo mitra', 'edit.php?post_type=apu_mitra', 'Mitra' ),
		array( 'Angka, layanan, sambutan, profil, jalur, karier, PPKIP, kontak', 'customize.php?autofocus[panel]=apu', 'Sesuaikan > Isi Tema AP UNISA' ),
		array( 'Halaman Dosen, Profil, Kontak, dan lainnya', 'edit.php?post_type=page', 'Laman. Pilih tampilannya di kolom Templat; paragraf pengantar diambil dari Kutipan' ),
		array( 'Menu header dan footer', 'nav-menus.php', 'Menu. Nama menu footer menjadi judul kolomnya' ),
	);
	echo '<div class="wrap"><h1>Tema AP UNISA</h1>';
	if ( isset( $_GET['selesai'] ) ) { // phpcs:ignore
		echo '<div class="notice notice-success"><p>Konten awal sudah diisi.</p></div>';
	}
	echo '<h2>Di mana mengubah apa</h2><table class="widefat striped" style="max-width:860px"><thead><tr><th>Yang ingin diubah</th><th>Tempatnya</th></tr></thead><tbody>';
	foreach ( $rows as $r ) {
		printf( '<tr><td>%s</td><td><a href="%s">%s</a></td></tr>', esc_html( $r[0] ), esc_url( admin_url( $r[1] ) ), esc_html( $r[2] ) );
	}
	echo '</tbody></table><h2>Isi konten awal</h2><p style="max-width:70ch">Mengisi slide, highlight, dosen, publikasi, testimoni, mitra, halaman, dan menu sesuai desain yang disetujui. Bagian yang sudah berisi akan dilewati.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="apu_seed">';
	wp_nonce_field( 'apu_seed' );
	submit_button( 'Isi konten awal' );
	echo '</form></div>';
}

/**
 * Isi berkas untuk konten awal. Gambar yang hanya dipakai seed ada di seed/img/ dan tidak ikut ZIP rilis
 * (supaya paket kecil), jadi di server yang dipasang dari ZIP gambar itu diunduh dari repo GitHub tema
 * (alamatnya dari Update URI), pada tag versi yang terpasang lalu branch main.
 */
function apu_seed_file( $file ) {
	if ( ! is_string( $file ) ) {
		return '';
	}
	$file   = ltrim( str_replace( '\\', '/', $file ), '/' );
	$is_doc = 0 === strpos( $file, '../dokumen/' );
	$rel    = $is_doc ? substr( $file, 11 ) : $file;
	if ( '' === $rel || false !== strpos( $rel, '..' ) || ! preg_match( '/^[a-z0-9_.-]+(?:\/[a-z0-9_.-]+)*\.(?:jpg|jpeg|png|webp|gif|pdf)$/i', $rel ) ) {
		return '';
	}
	$root  = realpath( get_template_directory() );
	$dirs  = $is_doc ? array( 'assets/dokumen/' ) : array( 'seed/img/', 'assets/img/' );
	foreach ( $dirs as $dir ) {
		$path = $root ? realpath( $root . '/' . $dir . $rel ) : false;
		if ( $path && 0 === strpos( $path, $root . DIRECTORY_SEPARATOR ) && is_file( $path ) ) {
			return (string) file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		}
	}
	if ( ! preg_match( '#^https://github\.com/([\w.-]+)/([\w.-]+)/#', (string) apu_update_url(), $m ) ) {
		return '';
	}
	$paths = $is_doc ? array( "assets/dokumen/$rel" ) : array( "seed/img/$rel", "assets/img/$rel" ); // assets/img: rilis lama
	$refs  = array_unique( array( 'v' . wp_get_theme( get_template() )->get( 'Version' ), 'main' ) );
	foreach ( $refs as $ref ) {
		foreach ( $paths as $path ) {
			$res = wp_safe_remote_get( "https://raw.githubusercontent.com/$m[1]/$m[2]/$ref/" . implode( '/', array_map( 'rawurlencode', explode( '/', $path ) ) ), array( 'timeout' => 20, 'limit_response_size' => 8 * MB_IN_BYTES ) );
			if ( ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res ) ) {
				return (string) wp_remote_retrieve_body( $res );
			}
		}
	}
	return '';
}

/** Salin gambar tema ke Pustaka Media, satu kali per berkas. */
function apu_seed_image( $file, $title ) {
	$old = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_apu_asset', 'meta_value' => $file, 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( $old ) {
		return $old[0];
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$bytes = apu_seed_file( $file );
	$up    = '' === $bytes ? array( 'error' => 'kosong' ) : wp_upload_bits( basename( $file ), null, $bytes );
	if ( ! empty( $up['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment( array( 'post_title' => $title, 'post_mime_type' => $up['type'], 'post_status' => 'inherit' ), $up['file'] );
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	update_post_meta( $id, '_apu_asset', $file );
	return $id;
}

function apu_seed() {
	$data   = array(
		'apu_dosen'     => array(
			array( 'Dr. Dewi Amanatun Suryani, S.IP., MPA.', '', 'dosen-dewi.jpg', array( 'bidang' => 'Kebijakan dan tata kelola lingkungan, Manajemen informasi publik, Kebijakan gender, Pemberdayaan masyarakat dan UMKM', 'jabatan' => 'Penjamin Sistem Mutu Prodi', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6011382', 'scholar' => 'https://scholar.google.com/citations?user=AnVeEi8AAAAJ', 'beranda' => '1' ) ),
			array( 'Dr. Nur Faidati, SIP., MA.', '', 'dosen-faidati.jpg', array( 'bidang' => 'Pemberdayaan masyarakat, Kebijakan kesehatan masyarakat, Kebijakan publik, Studi pembangunan', 'jabatan' => 'Koordinator Kerja Sama dan Urusan Internasional', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6107596', 'beranda' => '1' ) ),
			array( 'Dr. Drs. Suyatno, M.M.', '', 'dosen-suyatno.jpg', array( 'bidang' => 'Manajemen SDM sektor publik, Strategi dan kinerja kelembagaan sektor publik, Kebijakan publik, Manajemen strategi', 'jabatan' => '', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6736940', 'scholar' => 'https://scholar.google.com/citations?user=3KomnsgAAAAJ', 'beranda' => '1' ) ),
			array( 'Gerry Katon Mahendra, S.IP, M.I.P.', '', 'dosen-gerry.jpg', array( 'bidang' => 'Kebijakan publik, Pelayanan publik, Tata kelola organisasi, Resolusi konflik', 'jabatan' => 'Koordinator Laboratorium Administrasi Publik', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6011278', 'scholar' => 'https://scholar.google.com/citations?user=vI236PMAAAAJ', 'beranda' => '1' ) ),
			array( 'Erni Saharuddin, S.Sos., MPA.', '', 'dosen-erni.jpg', array( 'bidang' => 'Kebijakan publik, Manajemen bencana, Governansi digital, Tata kelola organisasi', 'jabatan' => 'Ketua Program Studi', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6020175', 'scholar' => 'https://scholar.google.com/citations?user=T0n2ucIAAAAJ' ) ),
			array( 'Muhammad Khozin, S.IP., MPA.', '', 'dosen-khozin.jpg', array( 'bidang' => 'Pelayanan publik, MSDM sektor publik, Etika administrasi publik, Reformasi administrasi publik, Pengadaan barang dan jasa pemerintah', 'jabatan' => 'Koordinator Admisi dan Program RPL', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6020148', 'scholar' => 'https://scholar.google.com/citations?user=Oic80hgAAAAJ' ) ),
			array( 'Nur Fitri Mutmainah, S.IP., MPA.', '', 'dosen-fitri.jpg', array( 'bidang' => 'Tata kelola organisasi dan kelembagaan, Pelayanan publik, Kebijakan kesehatan masyarakat, Ketahanan keluarga, Kepemimpinan sektor publik', 'jabatan' => '', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6018778', 'scholar' => 'https://scholar.google.com/citations?user=Z_edCWoAAAAJ' ) ),
			array( 'Muhammad Salisul Khakim, S.IP., M.Sc.', '', 'dosen-khakim.jpg', array( 'bidang' => 'Ilmu politik, Ilmu pemerintahan, Kebijakan publik, Ketahanan negara', 'jabatan' => '', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6011386', 'scholar' => 'https://scholar.google.com/citations?user=Ibwin0IAAAAJ' ) ),
			array( 'M. Fajrus Shodiq, S.IP., M.KP.', '', 'dosen-fajrus.jpg', array( 'bidang' => 'Kemitraan multipihak, Formulasi kebijakan, Komunikasi dan advokasi kebijakan', 'jabatan' => 'Koordinator Kurikulum', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6953777', 'scholar' => 'https://scholar.google.com/citations?user=unKHqiIAAAAJ' ) ),
			array( 'Bhakti Gusti Walinegoro, S.IP., MPP.', '', 'dosen-bhakti.jpg', array( 'bidang' => 'Pemerintahan digital, Organisasi dan kelembagaan sektor publik, Tata kelola pemerintahan desa, Kepemimpinan sektor publik', 'jabatan' => 'Koordinator Kemahasiswaan dan Media Digital', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6991001', 'scholar' => 'https://scholar.google.com/citations?user=bePyuMkAAAAJ' ) ),
			array( 'Mohamad Sukarno, S.IP., M.IP.', '', 'dosen-sukarno.jpg', array( 'bidang' => 'TIK, E-government, Gerakan sosial, Kebijakan publik, Partai politik', 'jabatan' => 'Koordinator Penelitian, Pengabdian, dan Tugas Akhir', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6952851', 'scholar' => 'https://scholar.google.com/citations?user=0Z40sBoAAAAJ' ) ),
			array( 'Prof. Dr. Erwan Agus Purwanto, M.Si.', '', 'tamu/tamu-erwan.jpg', array( 'jenis' => 'akademisi', 'asal' => 'Universitas Gadjah Mada' ) ),
			array( 'Dr. Bevaola Kusumasari', '', 'tamu/tamu-bevaola.jpg', array( 'jenis' => 'akademisi', 'asal' => 'Universitas Gadjah Mada' ) ),
			array( 'Drs. Bambang Purwoko, MA', '', 'tamu/tamu-bambang.png', array( 'jenis' => 'akademisi', 'asal' => 'Universitas Gadjah Mada' ) ),
			array( 'Dr. Drs. Ratminto, M.Pol', '', 'tamu/tamu-ratminto.jpg', array( 'jenis' => 'akademisi', 'asal' => 'Universitas Gadjah Mada' ) ),
			array( 'Dr. Phil. Ahmad Norma Permata, S.Ag., M.A', '', 'tamu/tamu-norma.png', array( 'jenis' => 'akademisi', 'asal' => 'Universitas Islam Negeri Sunan Kalijaga' ) ),
			array( 'Prof. Dr. Ahmad Puad Mat Som, M.BA.', '', 'tamu/tamu-ahmadpuad.jpg', array( 'jenis' => 'akademisi', 'asal' => 'Universiti Sultan Zainal Abidin, Malaysia' ) ),
			array( 'Dr. Joao Muni', '', 'tamu/tamu-joao.jpg', array( 'jenis' => 'akademisi', 'asal' => 'Dili Institute of Technology' ) ),
			array( 'Hajriyanto Y. Thohari', '', 'tamu/tamu-hajriyanto.png', array( 'jenis' => 'praktisi', 'asal' => 'Duta Besar RI untuk Lebanon' ) ),
			array( 'Prof. Sri Puryono', '', 'tamu/tamu-sripuryono.png', array( 'jenis' => 'praktisi', 'asal' => 'Sekretaris Daerah Jawa Tengah 2014-2019' ) ),
			array( 'Sutrisnowati, SH., MH., M.Psi.', '', 'tamu/tamu-sutrisnowati.jpg', array( 'jenis' => 'praktisi', 'asal' => 'Anggota Bawaslu DIY' ) ),
			array( 'Drs. H. Sri Purnomo, M.Si.', '', 'tamu/tamu-sripurnomo.jpg', array( 'jenis' => 'praktisi', 'asal' => 'Bupati Sleman 2016-2021' ) ),
			array( 'Drs. H. M. Syarif Hidayat, M.M.', '', 'tamu/tamu-syarif.jpg', array( 'jenis' => 'praktisi', 'asal' => 'Bupati Musi Rawas Utara 2016-2021' ) ),
			array( 'Drs. Kasman Lassa, SH., MH.', '', 'tamu/tamu-kasman.jpg', array( 'jenis' => 'praktisi', 'asal' => 'Bupati Donggala 2019-2024' ) ),
			array( 'Sigit Purnomo Syamsuddin Said, S.AP.', '', 'tamu/tamu-sigit.jpg', array( 'jenis' => 'praktisi', 'asal' => 'Wakil Wali Kota Palu 2016-2021' ) ),
			array( 'Dr. Joko Hastaryo', '', 'tamu/tamu-joko.jpg', array( 'jenis' => 'praktisi', 'asal' => 'Kepala Dinas Kesehatan Kabupaten Sleman' ) ),
			array( 'H. Harda Kiswaya, SE., M.Si.', '', 'tamu/tamu-harda.png', array( 'jenis' => 'praktisi', 'asal' => 'Kepala Badan Keuangan dan Aset Daerah 2017-2020' ) ),
		),
		'apu_slide'     => array(
			array( 'Health Policies for a Bright Future.', 'Kuliah Administrasi Publik dengan kekhasan tata kelola organisasi dan kebijakan kesehatan masyarakat, di kampus yang dikenal unggul di bidang kesehatan.', 'hero-desatech.jpg', array( 'kicker' => 'S1 Administrasi Publik', 'caption' => 'Pelatihan DESA-TECH, Gunungkidul', 'tombol_1' => 'Daftar sekarang', 'url_1' => '/daftar/', 'tombol_2' => 'Lihat jalur kuliah', 'url_2' => '#jalur', 'akreditasi' => '1' ) ),
			array( 'Sudah bekerja? Lanjutkan ke sarjana.', 'Pengalaman kerja di instansi atau organisasi dihitung sebagai SKS lewat Rekognisi Pembelajaran Lampau, dengan kelas khusus untuk mahasiswa RPL.', 'hero-kelas.jpg', array( 'kicker' => 'Jalur RPL', 'caption' => 'Suasana perkuliahan', 'tombol_1' => 'Pelajari jalur RPL', 'url_1' => '#jalur' ) ),
			array( 'Belajar dari desa hingga Mindanao.', 'Kuliah tamu, student exchange, dan riset bersama mitra dalam dan luar negeri, termasuk Mindanao State University.', 'hero-international.jpg', array( 'kicker' => 'Jejaring internasional', 'caption' => 'Kuliah internasional', 'tombol_1' => 'Baca kabar terbaru', 'url_1' => '#kabar' ) ),
		),
		'apu_publikasi' => array(
			array( 'The Role of the Tourism Village Communication Forum in the Development of Tourism Villages in Sleman Regency, Indonesia', '', '', array( 'tahun' => '2026', 'penulis' => 'J. Suharsa, D. A. Suryani', 'jurnal' => 'Jurnal Pemerintahan dan Kebijakan', 'volume' => '7(2)' ) ),
			array( 'Empowerment of Superior Free-Range Chicken Farmers Through a Participatory Action Research Approach to Strengthen Economic Independence', '', '', array( 'tahun' => '2026', 'penulis' => 'S. Suyatno, D. A. Suryani', 'jurnal' => 'TAAWUN', 'volume' => '6(1)' ) ),
			array( 'Partisipasi Perempuan dalam Politik dan Pengambilan Keputusan di Kabupaten Gunungkidul', '', '', array( 'tahun' => '2025', 'penulis' => 'A. P. Dewi, D. A. Suryani', 'jurnal' => 'Journal of Public Administration and Local Governance', 'volume' => '9(1)' ) ),
			array( 'Implementasi Penggunaan Online Single Submission (OSS) dalam Penerbitan Sertifikat Badan Usaha (SBU) Konstruksi: Studi Kasus CV Multi Lisensi', '', '', array( 'tahun' => '2025', 'penulis' => 'D. Fitriyani, D. A. Suryani', 'jurnal' => 'Professional: Jurnal Komunikasi dan Administrasi Publik', 'volume' => '12(2)' ) ),
		),
		'apu_testimoni' => array(
			array( 'Nuril Mawaddah, S.A.P.', 'Para dosen yang egaliter dan friendly juga menjadi support system terbaik bagi mahasiswa dalam mengembangkan diri di bidang akademik maupun non-akademik.', 'alumni-nuril.webp', array( 'ket' => 'Alumni 2021 · Studi S2 Manajemen Kebijakan Publik, Universitas Gadjah Mada' ) ),
			array( 'Sukanti, S.A.P.', 'Program Studi Administrasi Publik UNISA merupakan program studi yang memberikan kesempatan bagi mahasiswa untuk berkembang baik soft skill maupun hard skill dengan berbagai macam metode pembelajaran.', 'alumni-sukanti.webp', array( 'ket' => 'Alumni 2020 · Dinas Pemberdayaan Masyarakat dan Desa, Pengendalian Penduduk dan KB Kabupaten Kulon Progo' ) ),
		),
		'apu_mitra'     => array(
			array( 'Ilmu Pemerintahan UMY', '', 'mitra/ipumy.jpg', array( 'ket' => '' ) ),
			array( 'Magister Ilmu Pemerintahan UMY', '', 'mitra/mipumy.jpg', array( 'ket' => 'Pendidikan, penelitian, dan pengabdian masyarakat.' ) ),
			array( 'Administrasi Publik UM Sukabumi', '', 'mitra/umsukabumi.jpg', array( 'ket' => 'Pendidikan, penelitian, dan pengabdian masyarakat.' ) ),
			array( 'Mindanao State University', '', 'mitra/mindanao.jpg', array( 'ket' => 'Kuliah internasional, workshop, pengabdian masyarakat, dan tinjauan kurikulum bersama.' ) ),
			array( 'Pemerintah Kabupaten Musi Rawas', '', 'mitra/musirawas.jpg', array( 'ket' => '' ) ),
			array( 'Komisi Informasi Daerah Istimewa Yogyakarta', '', '', array( 'ket' => 'Tata kelola organisasi, edukasi, sosialisasi, dan advokasi sengketa informasi publik.' ) ),
			array( 'PT Sinergi Visi Utama', '', '', array( 'ket' => 'Pendidikan, penelitian, dan pengabdian masyarakat.' ) ),
		),
	);

	foreach ( $data as $type => $items ) {
		if ( get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) ) ) {
			continue;
		}
		foreach ( $items as $i => $it ) {
			list( $title, $excerpt, $image, $meta ) = $it;
			$id = wp_insert_post( wp_slash( array( 'post_type' => $type, 'post_status' => 'publish', 'post_title' => $title, 'post_excerpt' => $excerpt, 'menu_order' => ( $i + 1 ) * 10 ) ) );
			if ( ! $id ) {
				continue;
			}
			foreach ( apu_meta_schema()[ $type ] ?? array() as $key => $f ) {
				$v = $meta[ $key ] ?? '';
				if ( 'image' === $f[1] && $v ) {
					$v = apu_seed_image( $v, $title );
				}
				update_post_meta( $id, "_apu_$key", wp_slash( $v ) );
			}
			if ( $image ) {
				set_post_thumbnail( $id, apu_seed_image( $image, $title ) );
			}
		}
	}

	// Halaman beranda dan kabar, hanya bila situs belum punya beranda statis.
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		$ids = array();
		foreach ( array( 'beranda' => 'Beranda', 'kabar' => 'Kabar' ) as $slug => $title ) {
			$page         = get_page_by_path( $slug );
			$ids[ $slug ] = $page ? $page->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'comment_status' => 'closed' ) );
		}
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['beranda'] );
		update_option( 'page_for_posts', $ids['kabar'] );
	}

	foreach ( array( 'berita' => 'Berita', 'pengumuman' => 'Pengumuman', 'highlight' => 'Highlight', 'pengabdian' => 'Pengabdian', 'prestasi-mahasiswa' => 'Prestasi mahasiswa' ) as $slug => $name ) {
		if ( ! get_category_by_slug( $slug ) ) {
			wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
		}
	}
	// Komentar dan ping baru ditutup: situs prodi tidak memakai komentar, dan yang terbuka hanya menarik spam.
	update_option( 'default_comment_status', 'closed' );
	update_option( 'default_ping_status', 'closed' );
	apu_seed_docs();
	apu_seed_highlights();
	$ids          = apu_seed_pages();
	$news         = (int) get_option( 'page_for_posts' );
	$ids['kabar'] = $news ? $news : ( $ids['kabar'] ?? 0 );
	apu_seed_menus( $ids );
	update_option( 'apu_seeded', 1 );
	flush_rewrite_rules();
}

/** Jenis dokumen dan dokumen awal. Yang berkasnya belum ada dibuat sebagai draf supaya tinggal diunggah lalu diterbitkan. */
function apu_seed_docs() {
	$terms = array();
	foreach ( array( 'Akademik', 'Skripsi dan tugas akhir', 'PKL dan KKN', 'Formulir', 'Profil prodi' ) as $name ) {
		$t = term_exists( $name, 'apu_jenis' );
		$t = $t ? $t : wp_insert_term( $name, 'apu_jenis' );
		if ( ! is_wp_error( $t ) ) {
			$terms[ $name ] = (int) $t['term_id'];
		}
	}
	if ( get_posts( array( 'post_type' => 'apu_dokumen', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) ) ) {
		return;
	}
	$docs = array(
		array( 'Capaian Pembelajaran Prodi', 'Rumusan capaian pembelajaran lulusan.', 'Akademik', '../dokumen/capaian-pembelajaran.pdf', '' ),
		array( 'Sertifikat Akreditasi BAN-PT', 'Peringkat Baik Sekali, terbit 10 Desember 2025.', 'Profil prodi', '', 'https://drive.google.com/file/d/1OnOvFWmr3ZvzO8RNAoBhVCc3AlNdGQG4/view?usp=sharing' ),
		array( 'Panduan Akademik', '', 'Akademik', '', '' ),
		array( 'Kalender Akademik', '', 'Akademik', '', '' ),
		array( 'Template Skripsi', '', 'Skripsi dan tugas akhir', '', '' ),
		array( 'Panduan Penulisan Skripsi', '', 'Skripsi dan tugas akhir', '', '' ),
		array( 'Panduan PKL', '', 'PKL dan KKN', '', '' ),
	);
	foreach ( $docs as $i => $d ) {
		$id = wp_insert_post( wp_slash( array( 'post_type' => 'apu_dokumen', 'post_status' => $d[3] || $d[4] ? 'publish' : 'draft', 'post_title' => $d[0], 'post_excerpt' => $d[1], 'menu_order' => ( $i + 1 ) * 10 ) ) );
		if ( ! $id ) {
			continue;
		}
		wp_set_object_terms( $id, $terms[ $d[2] ] ?? array(), 'apu_jenis' );
		update_post_meta( $id, '_apu_berkas', $d[3] ? apu_seed_image( $d[3], $d[0] ) : '' );
		update_post_meta( $id, '_apu_url', $d[4] );
	}
}

/**
 * Banner Highlight awal. Bila beritanya ada di situs ini, bannernya dipasang di berita itu; bila tidak, dibuatkan Pos khusus banner.
 */
function apu_seed_highlights() {
	$cat = get_category_by_slug( 'highlight' );
	if ( ! $cat || $cat->count ) {
		return;
	}
	$rows = array(
		array( 'Belajar langsung dari peneliti', 'Kenali dosen tetap dan bidang kajian mereka.', 'banner-dosen', '/dosen/' ),
		array( 'Bronze Medal di kompetisi karya tulis esai', 'Diraih mahasiswa Administrasi Publik UNISA di Bali, 10 Mei 2025.', 'banner-esai', '/mahasiswa-administrasi-publik-unisa-raih-bronze-medal-dalam-kompetisi-karya-tulis-essay/' ),
		array( 'Pengabdian masyarakat bersama Mindanao State University', 'Sinergi lintas negara, 3 Februari 2026.', 'banner-msu', '/prodi-administrasi-publik-unisa-yogyakarta-meyelenggarakan-internasional-community-service-bekerjasama-dengan-mindanao-state-university/' ),
		array( 'Survei kebutuhan pelatihan bersama Kemantren Kraton', 'Kolaborasi prodi dengan pemerintah setempat, 22 April 2026.', 'banner-kraton', '/prodi-administrasi-publik-unisa-yogyakarta-berkolaborasi-dengan-kemantren-kraton-dalam-survey-kebutuhan-pelatihan-ksjps/' ),
		array( 'Dari kampus ke pelayanan publik', 'Dengar cerita lulusan yang kini melayani warga.', 'banner-alumni', '/mahasiswa/alumni-karier/' ),
	);
	foreach ( $rows as $i => $r ) {
		$post = get_page_by_path( trim( $r[3], '/' ), OBJECT, 'post' );
		$id   = $post ? $post->ID : wp_insert_post( wp_slash( array(
			'post_status'  => 'publish',
			'post_title'   => $r[0],
			'post_excerpt' => $r[1],
			'post_date'    => wp_date( 'Y-m-d H:i:s', time() - ( $i ? 3 * YEAR_IN_SECONDS : HOUR_IN_SECONDS ) ), // Banner dosen paling depan, banner alumni paling belakang.
		) ) );
		if ( ! $id ) {
			continue;
		}
		if ( ! $post ) {
			$known = in_array( $r[3], array( '/dosen/', '/mahasiswa/alumni-karier/' ), true );
			update_post_meta( $id, '_apu_tautan', $known ? $r[3] : '/kabar/' );
		}
		wp_set_post_categories( $id, array( $cat->term_id ), (bool) $post );
		update_post_meta( $id, '_apu_banner', apu_seed_image( "highlight/$r[2].jpg", $r[0] ) );
		update_post_meta( $id, '_apu_banner_ponsel', apu_seed_image( "highlight/$r[2]-ponsel.jpg", $r[0] ) );
	}
}
