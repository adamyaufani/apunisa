<?php
/**
 * Struktur halaman dan menu sesuai sitemap. Dipakai oleh apu_seed().
 *
 * slug => array( judul, judul menu, kutipan, templat, isi, anak ). Anak berupa halaman, atau array( label, URL ) untuk tautan luar.
 * Halaman yang isinya belum ada dari prodi dibiarkan kosong; tema menampilkan keterangan "sedang disiapkan".
 */
defined( 'ABSPATH' ) || exit;

function apu_b_p( ...$ps ) {
	return implode( '', array_map( function ( $p ) {
		return "<!-- wp:paragraph -->\n<p>$p</p>\n<!-- /wp:paragraph -->\n\n";
	}, $ps ) );
}
function apu_b_h( $t ) {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$t</h2>\n<!-- /wp:heading -->\n\n";
}
function apu_b_list( $items, $ordered = false ) {
	$tag = $ordered ? 'ol' : 'ul';
	$li  = implode( '', array_map( function ( $i ) {
		return "<!-- wp:list-item -->\n<li>$i</li>\n<!-- /wp:list-item -->\n";
	}, $items ) );
	return '<!-- wp:list' . ( $ordered ? ' {"ordered":true}' : '' ) . " -->\n<$tag class=\"wp-block-list\">$li</$tag>\n<!-- /wp:list -->\n\n";
}
function apu_b_tanya( $q, $a ) {
	return "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>$q</summary>" . apu_b_p( $a ) . "</details>\n<!-- /wp:details -->\n\n";
}

function apu_sitemap() {
	$pmb = 'https://pmb.unisayogya.ac.id';
	$pdf = get_template_directory_uri() . '/assets/dokumen/capaian-pembelajaran.pdf';
	$cp  = "<a href=\"$pdf\">Capaian Pembelajaran Prodi Administrasi Publik (PDF)</a>";

	return array(
		'profil'    => array( 'Profil', '', 'Mengenal Program Studi Administrasi Publik UNISA Yogyakarta: arah, pengelola, mutu, dan fasilitasnya.', 'profil', '', array(
			'tentang-prodi'          => array( 'Tentang Prodi', '', 'Bidang kajian, nilai, dan kekhasan Administrasi Publik UNISA.', '',
				apu_b_p(
					"Program Studi Administrasi Publik Universitas 'Aisyiyah Yogyakarta dibentuk untuk menghasilkan lulusan yang kompeten di bidang administrasi publik dan kebijakan publik. Kompetensi itu mencakup pelaksanaan, pengelolaan, evaluasi, dan monitoring organisasi publik maupun swasta, termasuk manajerial, kebijakan, kepentingan publik, dan urusan publik.",
					'Selain pengetahuan dan keterampilan mengelola organisasi publik, mahasiswa dibekali landasan etika dan pengetahuan Islam yang kuat agar unggul, profesional, dan mampu bersaing di tingkat lokal, nasional, hingga internasional.'
				) . apu_b_h( "Nilai ke-'Aisyiyahan" ) . apu_b_p( "Sebagai universitas yang didirikan organisasi perempuan Islam modern, Universitas 'Aisyiyah Yogyakarta menanamkan etika Islam dalam setiap kajian keilmuan. Di Administrasi Publik, yang dikedepankan adalah moralitas tanggung jawab dan keberpihakan pada kepentingan publik." )
				. apu_b_h( 'Diperkaya kajian kesehatan' ) . apu_b_p( 'Keunggulan UNISA di bidang kesehatan ikut memberi warna pada prodi ini. Kajiannya tidak hanya membahas persoalan umum, tetapi juga tata kelola dan kebijakan kesehatan masyarakat.' ), array() ),
			'visi-misi'              => array( 'Visi, Misi, dan Tujuan', '', 'Arah keilmuan prodi di bidang tata kelola organisasi dan kebijakan kesehatan masyarakat.', '',
				apu_b_h( 'Visi keilmuan' ) . apu_b_p( 'Menjadi Program Studi Administrasi Publik yang unggul dan pilihan di bidang tata kelola organisasi dan kebijakan kesehatan masyarakat berbasis nilai-nilai Islam berkemajuan.' )
				. apu_b_h( 'Misi' ) . apu_b_list( array(
					'Mengutamakan pendidikan, penelitian, dan pengabdian masyarakat bidang kesehatan masyarakat demi kebaikan masyarakat.',
					"Memberikan dukungan ilmu administrasi publik pada kebijakan, tata kelola, dan pelayanan kesehatan masyarakat pada Amal Usaha Muhammadiyah/'Aisyiyah.",
					"Mengembangkan kebijakan publik bidang kesehatan masyarakat bagi komunitas Muhammadiyah/'Aisyiyah.",
					'Mengembangkan kompetensi tenaga pengajar dan sumber daya manusia lainnya di bidang kesehatan masyarakat.',
				), true )
				. apu_b_h( 'Tujuan' ) . apu_b_list( array(
					'Menghasilkan lulusan berkarakter Islam berkemajuan, berintegritas, berjiwa wirausaha, serta menguasai ilmu administrasi dan teknologi di bidang tata kelola kelembagaan dan kebijakan kesehatan masyarakat.',
					'Menghasilkan karya ilmiah yang menjadi rujukan dalam pemecahan masalah di bidang tata kelola organisasi dan kebijakan kesehatan masyarakat.',
					'Menghasilkan karya inovatif dan aplikatif yang bermanfaat dalam tata kelola organisasi dan kebijakan kesehatan masyarakat.',
					'Menghasilkan model praksis pemberdayaan masyarakat di bidang kesehatan masyarakat berlandaskan nilai-nilai Islam berkemajuan.',
					'Menghasilkan pemikiran ilmu administrasi berdasarkan nilai-nilai Islam berkemajuan sebagai penguat moral spiritual dalam pelaksanaan Tridarma Perguruan Tinggi.',
				), true ), array() ),
			'pimpinan-struktur'      => array( 'Pimpinan dan Struktur', '', 'Ketua program studi, penjamin mutu, dan koordinator bidang.', 'struktur', '', array() ),
			'akreditasi'             => array( 'Akreditasi', '', 'Terakreditasi Baik Sekali oleh BAN-PT sejak Desember 2025.', '',
				apu_b_p( 'Program Studi S1 Administrasi Publik UNISA Yogyakarta terakreditasi <strong>Baik Sekali</strong> oleh Badan Akreditasi Nasional Perguruan Tinggi (BAN-PT). Peringkat ini naik dari akreditasi B pada periode sebelumnya.' )
				. "<!-- wp:table -->\n<figure class=\"wp-block-table\"><table><tbody><tr><td><strong>Peringkat</strong></td><td>Baik Sekali</td></tr><tr><td><strong>Nomor SK</strong></td><td>8523/SK/BAN-PT/Ak.KP/S/XII/2025</td></tr><tr><td><strong>Tanggal terbit</strong></td><td>10 Desember 2025</td></tr></tbody></table></figure>\n<!-- /wp:table -->\n\n"
				. apu_b_p( '<a href="https://drive.google.com/file/d/1OnOvFWmr3ZvzO8RNAoBhVCc3AlNdGQG4/view?usp=sharing">Lihat sertifikat akreditasi</a>' ), array() ),
			'fasilitas-laboratorium' => array( 'Fasilitas dan Laboratorium', '', 'Ruang belajar dan Laboratorium Administrasi Publik.', '', '', array() ),
			'penjamin-mutu'          => array( 'Penjamin Mutu', '', 'Sasaran strategis dan strategi dasar prodi, serta dokumen mutu.', '',
				apu_b_h( 'Sasaran strategis' ) . apu_b_list( array(
					'Terciptanya suasana akademik dan fasilitas yang mendukung peningkatan daya saing lulusan di tingkat nasional.',
					'Terbangunnya budaya riset dan publikasi ilmiah di bidang tata kelola organisasi dan kebijakan kesehatan masyarakat yang menjadi rujukan dalam pemecahan masalah.',
					'Tumbuhnya iklim yang kondusif untuk menghasilkan karya inovatif dan aplikatif yang berpeluang mendapatkan hak kekayaan intelektual dan paten.',
					'Terbentuknya pengembangan masyarakat bidang kesehatan berlandaskan nilai-nilai Islam berkemajuan.',
					'Meningkatnya kapasitas kelembagaan prodi dan kualitas kajian perempuan dan Islam berkemajuan pada tata kelola organisasi dan kebijakan kesehatan masyarakat.',
				), true )
				. apu_b_h( 'Strategi dasar' ) . apu_b_list( array(
					'Membangun kelembagaan dan budaya baru dalam tata kelola.',
					'Membangun Sistem Penjaminan Mutu Internal (SPMI) prodi berdasarkan peraturan universitas.',
					'Memberdayakan kelompok keilmuan untuk mengembangkan kurikulum dan meningkatkan kualitas pembelajaran.',
					'Menjalankan kegiatan mentoring untuk peningkatan kualitas keilmuan.',
					'Memfasilitasi pendidikan yang ramah difabel dan tanpa diskriminasi, serta mengelola aset prodi menuju kampus hijau berbasis teknologi informasi.',
					'Memublikasikan hasil penelitian dosen di tingkat nasional dan internasional.',
					'Mengembangkan jejaring dan kerja sama untuk peningkatan kapasitas SDM dan kelembagaan.',
					'Menerapkan Pedoman Hidup Islami Warga Kampus (PHIWK) dalam tata kelola prodi.',
				), true ), array() ),
			'zona-integritas'        => array( 'Zona Integritas', '', 'Komitmen prodi pada layanan yang bersih dan melayani.', '', '', array() ),
		) ),
		'akademik'  => array( 'Akademik', '', 'Apa yang dipelajari, bagaimana cara belajarnya, dan jalur kuliah yang bisa dipilih.', 'akademik', '', array(
			'sistem-pendidikan'       => array( 'Sistem Pendidikan', '', 'Delapan semester, 145 SKS, gelar S.A.P., dan metode belajarnya.', '',
				apu_b_p( 'Kurikulum Pendidikan Tinggi (KPT) dilaksanakan dalam satuan kredit semester. Perbaikan nilai dilakukan lewat remedial yang diselenggarakan setiap semester.' )
				. "<!-- wp:table -->\n<figure class=\"wp-block-table\"><table><tbody><tr><td><strong>Lama studi reguler</strong></td><td>8 semester</td></tr><tr><td><strong>Beban studi</strong></td><td>145 SKS</td></tr><tr><td><strong>Gelar</strong></td><td>S.A.P. (Sarjana Administrasi Publik)</td></tr></tbody></table></figure>\n<!-- /wp:table -->\n\n"
				. apu_b_h( 'Metode belajar' ) . apu_b_p( 'Perkuliahan teori berpusat pada mahasiswa (<em>student centered learning</em>), antara lain lewat diskusi kelompok kecil, simulasi, studi kasus, pembelajaran berbasis proyek, dan pembelajaran berbasis masalah.' )
				. apu_b_p( 'Di luar kelas, mahasiswa mengikuti seminar, praktikum, Praktik Kerja Lapangan (PKL), dan Kuliah Kerja Nyata (KKN).' ), array() ),
			'kurikulum'               => array( 'Kurikulum dan Mata Kuliah', '', 'Sebaran mata kuliah per semester.', 'tab', '', array() ),
			'capaian-pembelajaran'    => array( 'Capaian Pembelajaran', '', 'Kemampuan yang dimiliki mahasiswa saat lulus.', '',
				apu_b_p( 'Rumusan lengkap capaian pembelajaran lulusan tersedia dalam dokumen berikut.', $cp ), array() ),
			'profil-lulusan'          => array( 'Profil Lulusan dan Prospek Kerja', '', 'Lima profil lulusan dan tempat mereka bekerja.', '',
				apu_b_h( 'Administrator atau manajer sektor publik' ) . apu_b_p( 'Mampu memimpin dan mengelola organisasi pemerintah, swasta, nirlaba, atau badan usaha milik pemerintah dengan nilai-nilai publik yang sehat dan berintegritas.' )
				. apu_b_h( 'Analis kebijakan' ) . apu_b_p( 'Mampu mengolah informasi untuk menyusun rekomendasi kebijakan dengan metode ilmiah berbasis teknologi informasi.' )
				. apu_b_h( 'Pelaksana urusan publik' ) . apu_b_p( 'Mampu menjalankan pelayanan publik, pembangunan, atau hubungan pemerintahan berbasis digital dengan mengutamakan nilai-nilai Islam berkemajuan.' )
				. apu_b_h( 'Peneliti bidang administrasi' ) . apu_b_p( 'Mampu meneliti bidang administrasi publik beserta perkembangannya dengan metode ilmiah berbasis nilai-nilai Islam.' )
				. apu_b_h( 'Wirausaha' ) . apu_b_p( 'Mampu mengembangkan peluang usaha di bidang administrasi publik secara kreatif dan inovatif.' )
				. apu_b_h( 'Tempat bekerja' ) . apu_b_list( array( 'Lembaga pemerintah pusat dan daerah', 'Badan Usaha Milik Negara (BUMN) dan Daerah (BUMD)', 'Lembaga penelitian kebijakan publik', 'Perusahaan jasa konsultan sektor publik', 'Perusahaan swasta dan perbankan', 'Organisasi nonpemerintah dan lembaga swadaya masyarakat' ) ), array() ),
			'jalur-reguler'           => array( 'Jalur Reguler', '', 'Untuk lulusan SMA, SMK, dan MA.', '',
				apu_b_p( 'Program Reguler adalah jenjang Strata 1 untuk lulusan SMA, SMK, MA, dan sederajat. Kuliah berlangsung delapan semester dengan pembelajaran berbasis kasus, proyek, dan praktik di lapangan.' )
				. apu_b_h( 'Ringkasnya' ) . apu_b_list( array( 'Beban studi 145 SKS', 'Gelar S.A.P.', 'Praktik Kerja Lapangan dan KKN' ) )
				. apu_b_p( "Jadwal, biaya, dan cara mendaftar ada di <a href=\"/daftar/\">halaman Pendaftaran</a>." ), array() ),
			'jalur-rpl'               => array( 'Jalur RPL', '', 'Untuk yang sudah bekerja dan belum sarjana.', '',
				apu_b_p( 'Rekognisi Pembelajaran Lampau (RPL) adalah jenjang Strata 1 untuk lulusan SMA, SMK, MA, dan sederajat yang sudah bekerja dan belum sarjana. Pengalaman kerja diakui sebagai bagian dari beban studi.' )
				. apu_b_h( 'Ringkasnya' ) . apu_b_list( array( 'Pengalaman kerja dihitung sebagai SKS', 'Kelas khusus untuk mahasiswa RPL', 'Gelar S.A.P.' ) )
				. apu_b_p( "Jadwal, biaya, dan cara mendaftar ada di <a href=\"/daftar/\">halaman Pendaftaran</a>." ), array() ),
			'kalender-jadwal'         => array( 'Kalender dan Jadwal Kuliah', '', 'Kalender akademik dan jadwal kuliah semester berjalan.', '', '', array() ),
			'prosedur-panduan'        => array( 'Prosedur dan Panduan Akademik', '', 'Alur layanan akademik dan buku panduan.', '', '', array() ),
			'soft-skill-lapangan'     => array( 'Soft Skill dan Kuliah Lapangan', '', 'Program sertifikasi, PKL, dan KKN.', '',
				apu_b_h( 'Program sertifikasi' ) . apu_b_list( array( 'Praakademik', 'Baitul Arqam', 'Baitul Arqam Purna', 'TOEFL' ) )
				. apu_b_h( 'Belajar di lapangan' ) . apu_b_list( array( 'Praktik Kerja Lapangan (PKL)', 'Kuliah Kerja Nyata (KKN)' ) ), array() ),
		) ),
		'dosen'     => array( 'Dosen', '', '', 'dosen', '', array(
			'dosen-tamu' => array( 'Dosen Tamu', '', 'Akademisi, kepala daerah, dan praktisi yang pernah mengajar di prodi.', 'dosen-tamu', apu_b_p( '<em>Jabatan ditulis sesuai saat yang bersangkutan mengajar.</em>' ), array() ),
		) ),
		'riset'     => array( 'Riset dan Publikasi', 'Riset', 'Publikasi, penelitian, dan pengabdian dosen serta mahasiswa.', '', '', array(
			'publikasi'             => array( 'Publikasi', '', 'Karya ilmiah dosen dan mahasiswa yang terbit di jurnal.', 'publikasi', '', array() ),
			'penelitian-hibah'      => array( 'Penelitian dan Hibah', '', 'Penelitian yang berjalan dan hibah yang diterima.', '', '', array() ),
			'pengabdian-masyarakat' => array( 'Pengabdian Masyarakat', '', 'Pendampingan kalurahan, DESA-TECH, dan kegiatan lain bersama warga.', 'kategori:pengabdian', '', array() ),
			'ppkip'                 => array( 'PPKIP', '', 'Pusat Kajian Kebijakan dan Inovasi Pelayanan Publik.', 'ppkip:pengabdian', '', array() ),
		) ),
		'mahasiswa' => array( 'Kemahasiswaan', 'Mahasiswa', 'Organisasi, prestasi, alumni, dan layanan untuk mahasiswa.', '', '', array(
			'organisasi'               => array( 'Organisasi Mahasiswa (CORPAS)', '', 'Organisasi mahasiswa Administrasi Publik UNISA.', '',
				apu_b_p( 'CORPAS adalah organisasi mahasiswa Administrasi Publik UNISA Yogyakarta. Ikuti kegiatannya di <a href="https://www.instagram.com/corpasunisa_yk/">Instagram @corpasunisa_yk</a>.' ), array() ),
			'prestasi'                 => array( 'Prestasi', '', 'Penghargaan mahasiswa di bidang akademik dan nonakademik.', 'kategori:prestasi-mahasiswa', '', array() ),
			'alumni-karier'            => array( 'Alumni dan Karier', '', 'Cerita lulusan dan tempat mereka bekerja.', 'alumni', '', array() ),
			'testimoni'                => array( 'Testimoni', '', 'Kesan alumni selama kuliah di Administrasi Publik UNISA.', 'testimoni', '', array() ),
			'student-exchange-beasiswa' => array( 'Student Exchange dan Beasiswa', '', 'Kesempatan belajar di luar negeri dan bantuan biaya.', '', '', array() ),
			array( 'Layanan Psikologi', 'https://kemahasiswaan.unisayogya.ac.id/biro-layanan-psikologi-blp/' ),
			array( 'Layanan Kesehatan', 'https://kemahasiswaan.unisayogya.ac.id/info-layanan-kesehatan/' ),
		) ),
		'kabar'     => array( 'Kabar', '', '', '', '', array(
			array( 'Berita', 'kategori:berita' ),
			array( 'Pengumuman', 'kategori:pengumuman' ),
			array( 'Event', 'event' ),
		) ),
		'kontak'    => array( 'Kontak', '', 'Hubungi prodi untuk pertanyaan seputar kuliah, pendaftaran, dan kerja sama.', 'kontak', '', array() ),
		'kerja-sama' => array( 'Kerja Sama dan Mitra', 'Kerja Sama', 'Lembaga dan perguruan tinggi yang bekerja sama dengan prodi.', 'mitra', '', array() ),
		'daftar'    => array( 'Daftar Kuliah di Administrasi Publik UNISA', 'Info Pendaftaran', 'Cek jadwal, biaya, dan syaratnya di sini, lalu daftar lewat situs PMB UNISA Yogyakarta.', 'daftar', '', array(
			array( 'Kenapa AP UNISA', '/daftar/#profil' ),
			array( 'Biaya Kuliah', '/daftar/#biaya' ),
			array( 'Alur dan Syarat', '/daftar/#alur' ),
			'beasiswa' => array( 'Beasiswa', '', 'Pilihan beasiswa untuk calon mahasiswa.', '',
				apu_b_p( 'UNISA Yogyakarta membuka beasiswa berikut untuk calon mahasiswa di Gelombang Khusus tahun akademik 2027/2028.' )
				. apu_b_list( apu_lines( apu( 'beasiswa_daftar' ) ) )
				. apu_b_p( "Syarat dan jadwal tiap beasiswa ada di <a href=\"$pmb/beasiswa/\">situs PMB UNISA</a>." ), array() ),
			'faq'      => array( 'Tanya Jawab', '', 'Jawaban singkat untuk pertanyaan yang sering muncul.', '',
				apu_b_tanya( 'Apa akreditasi prodi ini?', 'Baik Sekali dari BAN-PT, berdasarkan SK yang terbit pada 10 Desember 2025.' )
				. apu_b_tanya( 'Berapa lama kuliahnya?', 'Jalur Reguler berlangsung delapan semester dengan beban 145 SKS.' )
				. apu_b_tanya( 'Apa gelar yang didapat?', 'Sarjana Administrasi Publik (S.A.P.).' )
				. apu_b_tanya( 'Saya sudah bekerja. Apakah bisa kuliah?', 'Bisa, lewat jalur Rekognisi Pembelajaran Lampau (RPL). Pengalaman kerja diakui sebagai bagian dari beban studi, dan ada kelas khusus RPL.' )
				. apu_b_tanya( 'Lulusannya bekerja di mana?', 'Antara lain di pemerintah pusat dan daerah, BUMN dan BUMD, konsultan sektor publik, perbankan, dan LSM.' )
				. apu_b_tanya( 'Di mana mendaftar?', "Semua pendaftaran dilakukan lewat <a href=\"$pmb\">situs PMB UNISA Yogyakarta</a>." ), array() ),
		) ),
		'event'     => array( 'Event', '', 'Seminar, kuliah tamu, dan tenggat penting di prodi.', 'event', '', array() ),
		'unduhan'   => array( 'Unduhan', '', 'Template skripsi, panduan akademik, formulir, dan dokumen prodi lainnya.', 'unduhan', '', array() ),
	);
}

/** Buat halaman dari sitemap. Alamat yang sudah terisi tidak diubah. Mengembalikan daftar jalur => ID. */
function apu_seed_pages( $tree = null, $parent = 0, $path = '' ) {
	$ids   = array();
	$order = 0;
	foreach ( $tree ?? apu_sitemap() as $slug => $p ) {
		$order += 10;
		if ( is_int( $slug ) ) {
			continue;
		}
		list( $title, , $excerpt, $tpl, $content, $kids ) = $p;
		list( $tpl, $cat ) = array_pad( explode( ':', $tpl ), 2, '' );
		$old = get_page_by_path( $path . $slug );
		$id  = $old ? $old->ID : wp_insert_post( wp_slash( array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => $title,
			'post_name'      => $slug,
			'post_excerpt'   => $excerpt,
			'post_content'   => $content,
			'post_parent'    => $parent,
			'menu_order'     => $order,
			'comment_status' => 'closed',
			'page_template'  => $tpl ? "page-templates/template-$tpl.php" : '',
		) ) );
		if ( ! $old && $cat ) {
			update_post_meta( $id, '_apu_kategori', $cat );
		}
		$ids[ $path . $slug ] = $id;
		$ids                 += apu_seed_pages( $kids, $id, "$path$slug/" );
	}
	return $ids;
}

/** Satu item menu dari jalur halaman, "kategori:slug", atau URL. */
function apu_seed_menu_item( $menu, $label, $target, $ids, $parent = 0 ) {
	$item = array( 'menu-item-title' => $label, 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent );
	if ( isset( $ids[ $target ] ) ) {
		$item += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $ids[ $target ] );
	} elseif ( 0 === strpos( $target, 'kategori:' ) ) {
		$cat = get_category_by_slug( substr( $target, 9 ) );
		if ( ! $cat ) {
			return 0;
		}
		$item += array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'category', 'menu-item-object-id' => $cat->term_id );
	} else {
		$item += array( 'menu-item-type' => 'custom', 'menu-item-url' => apu_url( $target ) );
	}
	return wp_update_nav_menu_item( $menu, 0, wp_slash( $item ) );
}

/** Anak sebuah halaman di sitemap sebagai label => tujuan. */
function apu_seed_kids( $path, $kids ) {
	// Bertanda "Pindah" di sitemap: halamannya ada, tetapi tidak masuk submenu (permintaan klien).
	$pindah = array( 'profil/akreditasi', 'akademik/profil-lulusan', 'mahasiswa/prestasi' );
	$out    = array();
	foreach ( $kids as $slug => $k ) {
		if ( in_array( "$path/$slug", $pindah, true ) ) {
			continue;
		}
		$out[ is_int( $slug ) ? $k[0] : ( $k[1] ? $k[1] : $k[0] ) ] = is_int( $slug ) ? $k[1] : "$path/$slug";
	}
	if ( 'akademik' === $path ) {
		$out['Unduhan Dokumen'] = 'unduhan';
	}
	return $out;
}

function apu_seed_menus( $ids ) {
	$map   = apu_sitemap();
	$utama = array();
	foreach ( array( 'profil', 'akademik', 'dosen', 'riset', 'mahasiswa', 'kabar', 'kontak' ) as $slug ) {
		$utama[ $map[ $slug ][1] ? $map[ $slug ][1] : $map[ $slug ][0] ] = array( $slug, apu_seed_kids( $slug, $map[ $slug ][5] ) );
	}
	$daftar = array( $map['daftar'][1] => 'daftar' ) + apu_seed_kids( 'daftar', $map['daftar'][5] );
	$menus  = array(
		'utama'    => array( 'Menu Utama', $utama ),
		'daftar'   => array( 'Submenu Daftar', $daftar ),
		'footer-1' => array( 'Prodi', array( 'Profil' => 'profil', 'Akreditasi' => 'profil/akreditasi', 'Kurikulum' => 'akademik/kurikulum', 'Dosen' => 'dosen', 'Publikasi' => 'riset/publikasi', 'Kerja Sama' => 'kerja-sama', 'Zona Integritas' => 'profil/zona-integritas' ) ),
		'footer-2' => array( 'Tautan', array( 'Unduhan' => 'unduhan', 'Kabar' => 'kabar', 'Pendaftaran' => 'daftar', 'UNISA Yogyakarta' => 'https://www.unisayogya.ac.id', 'SIMPTT Mahasiswa' => 'http://sim.unisayogya.ac.id/simptt-mahasiswa/' ) ),
	);
	$loc = get_nav_menu_locations();
	foreach ( $menus as $where => $m ) {
		if ( ! empty( $loc[ $where ] ) && wp_get_nav_menu_object( $loc[ $where ] ) ) {
			continue;
		}
		$menu = wp_get_nav_menu_object( $m[0] );
		$mid  = $menu ? $menu->term_id : wp_create_nav_menu( $m[0] );
		if ( is_wp_error( $mid ) ) {
			continue;
		}
		if ( ! $menu ) {
			foreach ( $m[1] as $label => $target ) {
				$top = apu_seed_menu_item( $mid, $label, is_array( $target ) ? $target[0] : $target, $ids );
				foreach ( is_array( $target ) ? $target[1] : array() as $kid => $kid_target ) {
					apu_seed_menu_item( $mid, $kid, $kid_target, $ids, $top );
				}
			}
		}
		$loc[ $where ] = $mid;
	}
	set_theme_mod( 'nav_menu_locations', $loc );
}
