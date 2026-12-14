<?php
/**
 * Semua teks, tautan, dan gambar tetap di tema, beserta nilai bawaannya.
 * Satu daftar ini dipakai untuk membuat isian di Tampilan > Sesuaikan dan untuk membaca nilainya lewat apu().
 *
 * Format kolom: kunci => array( label, tipe, bawaan ). Tipe: text, textarea, url, check, image, number, date, atau array pilihan.
 */
defined( 'ABSPATH' ) || exit;

function apu_schema() {
	static $schema = null;
	if ( null !== $schema ) {
		return $schema;
	}
	$show  = array( 'Tampilkan di beranda', 'check', 1 );
	$hide  = array( 'Tampilkan di beranda', 'check', 0 ); // Sudah punya halaman sendiri (permintaan klien).
	$icons = array(
		'kesehatan' => 'Kesehatan',
		'perisai'   => 'Perisai',
		'gedung'    => 'Gedung',
		'dunia'     => 'Bola dunia',
		'orang'     => 'Orang',
		'buku'      => 'Buku',
	);

	$schema = array(
		'umum'      => array( 'Identitas, kontak, dan media sosial', array(
			'brand_judul' => array( 'Nama prodi di header', 'text', 'Administrasi Publik' ),
			'brand_sub'   => array( 'Keterangan di bawah nama', 'text', 'Program Sarjana' ),
			'logo'        => array( 'Logo untuk latar terang', 'image', 'logo-unisa-navy.png' ),
			'logo_putih'  => array( 'Logo untuk latar gelap (footer)', 'image', 'logo-unisa-putih.png' ),
			'share_img'   => array( 'Gambar saat dibagikan di WhatsApp, Facebook, X (1200x630 px, di bawah 300 KB)', 'image', 'share.jpg' ),
			'meta_desc'   => array( 'Deskripsi situs untuk Google (maks. 160 karakter)', 'textarea', "Program Studi S1 Administrasi Publik Universitas 'Aisyiyah Yogyakarta. Terakreditasi Baik Sekali, kekhasan kebijakan kesehatan, jalur Reguler dan RPL." ),
			'bahasa'      => array( 'Bahasa di header (perlu plugin GTranslate; kode dipisah koma, contoh: id,en)', 'text', 'id,en' ),
			'pmb_label'   => array( 'Teks tombol pendaftaran', 'text', 'Daftar sekarang' ),
			'pmb_url'     => array( 'Tautan situs PMB (dibuka dari halaman Pendaftaran)', 'url', 'https://pmb.unisayogya.ac.id' ),
			'wa'          => array( 'Nomor WhatsApp prodi', 'text', '0856 4359 3021' ),
			'telepon'     => array( 'Telepon', 'text', '(0274) 4469199' ),
			'alamat'      => array( 'Alamat', 'textarea', 'Kampus Terpadu, Jl. Siliwangi (Ring Road Barat) No. 63, Nogotirto, Gamping, Sleman, Yogyakarta 55292' ),
			'instagram'   => array( 'Instagram', 'url', 'https://www.instagram.com/administrasipublikunisa/' ),
			'facebook'    => array( 'Facebook', 'url', '' ),
			'youtube'     => array( 'YouTube', 'url', '' ),
			'copyright'   => array( 'Teks hak cipta', 'text', "Program Studi Administrasi Publik, Universitas 'Aisyiyah Yogyakarta" ),
		) ),
		'ticker'    => array( 'Running text event', array(
			'ticker_tampil' => array( 'Tampilkan di', array( 'beranda' => 'Beranda saja', 'semua' => 'Semua halaman', 'tidak' => 'Jangan tampilkan' ), 'semua' ),
		) ),
		'hero'      => array( 'Beranda: Akreditasi di hero', array(
			'akre_judul' => array( 'Akreditasi', 'text', 'Terakreditasi Baik Sekali' ),
			'akre_ket'   => array( 'Keterangan', 'text', 'BAN-PT, Desember 2025' ),
		) ),
		'unggulan'  => array( 'Beranda: Kenapa AP UNISA', array(
			'unggulan_show'     => $show,
			'unggulan_judul'    => array( 'Judul', 'text', 'Kenapa AP UNISA?' ),
			'unggulan_angka'    => array( 'Keunggulan utama: angka', 'text', '3,5' ),
			'unggulan_satuan'   => array( 'Keunggulan utama: satuan', 'text', 'tahun' ),
			'unggulan_utama'    => array( 'Keunggulan utama: judul', 'text', 'Bisa lulus lebih cepat' ),
			'unggulan_ket'      => array( 'Keunggulan utama: keterangan', 'textarea', 'Gelar S.A.P. bisa kamu raih dalam 3,5 tahun.' ),
			'unggulan_url'      => array( 'Keunggulan utama: tautan', 'url', '/akademik/jalur-reguler/' ),
			'unggulan_1_judul'  => array( 'Poin 1: judul', 'text', 'Terakreditasi Baik Sekali' ),
			'unggulan_1_ket'    => array( 'Poin 1: keterangan', 'textarea', 'Peringkat dari BAN-PT, terbit Desember 2025.' ),
			'unggulan_1_ikon'   => array( 'Poin 1: ikon', $icons, 'perisai' ),
			'unggulan_1_url'    => array( 'Poin 1: tautan', 'url', '/profil/akreditasi/' ),
			'unggulan_2_judul'  => array( 'Poin 2: judul', 'text', 'Pengalaman kerja diakui jadi SKS' ),
			'unggulan_2_ket'    => array( 'Poin 2: keterangan', 'textarea', 'Lewat jalur RPL, dengan kelas khusus untuk yang sudah bekerja.' ),
			'unggulan_2_ikon'   => array( 'Poin 2: ikon', $icons, 'orang' ),
			'unggulan_2_url'    => array( 'Poin 2: tautan', 'url', '/akademik/jalur-rpl/' ),
			'unggulan_3_judul'  => array( 'Poin 3: judul', 'text', 'Magang di instansi pemerintah' ),
			'unggulan_3_ket'    => array( 'Poin 3: keterangan', 'textarea', 'Belajar langsung di kantor pemerintahan dan lembaga publik.' ),
			'unggulan_3_ikon'   => array( 'Poin 3: ikon', $icons, 'gedung' ),
			'unggulan_3_url'    => array( 'Poin 3: tautan', 'url', '/akademik/soft-skill-lapangan/' ),
			'unggulan_4_judul'  => array( 'Poin 4: judul (opsional)', 'text', '' ),
			'unggulan_4_ket'    => array( 'Poin 4: keterangan', 'textarea', '' ),
			'unggulan_4_ikon'   => array( 'Poin 4: ikon', $icons, 'dunia' ),
			'unggulan_4_url'    => array( 'Poin 4: tautan', 'url', '' ),
		) ),
		'fakta'     => array( 'Fakta dalam angka', array(
			'fakta_show'    => array( 'Tampilkan di beranda', 'check', 0 ), // Diganti "Kenapa AP UNISA"; tetap dipakai di halaman Profil, Akademik, dan Daftar.
			'fakta_judul'   => array( 'Judul', 'text', 'Fakta dalam angka' ),
			'fakta_1_num'   => array( 'Angka 1', 'number', 145 ),
			'fakta_1_label' => array( 'Label 1', 'text', 'SKS' ),
			'fakta_1_ket'   => array( 'Keterangan 1', 'text', 'Beban studi hingga gelar S.A.P.' ),
			'fakta_2_num'   => array( 'Angka 2', 'number', 11 ),
			'fakta_2_label' => array( 'Label 2', 'text', 'dosen tetap' ),
			'fakta_2_ket'   => array( 'Keterangan 2', 'text', 'Semuanya punya profil SINTA' ),
			'fakta_3_num'   => array( 'Angka 3', 'number', 8 ),
			'fakta_3_label' => array( 'Label 3', 'text', 'semester' ),
			'fakta_3_ket'   => array( 'Keterangan 3', 'text', 'Lama kuliah jalur Reguler' ),
			'fakta_4_num'   => array( 'Angka 4', 'number', 2 ),
			'fakta_4_label' => array( 'Label 4', 'text', 'jalur kuliah' ),
			'fakta_4_ket'   => array( 'Keterangan 4', 'text', 'Reguler dan RPL' ),
		) ),
		'layanan'   => array( 'Beranda: Layanan', array(
			'layanan_show'    => $show,
			'layanan_kicker'  => array( 'Label kecil', 'text', 'Akses cepat' ),
			'layanan_judul'   => array( 'Judul', 'text', 'Layanan apa yang kamu cari?' ),
			'layanan_1_nama'  => array( 'Kartu 1: nama', 'text', 'Akademik' ),
			'layanan_1_untuk' => array( 'Kartu 1: keterangan', 'text', 'Untuk mahasiswa' ),
			'layanan_1_url'   => array( 'Kartu 1: tautan', 'url', '/akademik/' ),
			'layanan_1_foto'  => array( 'Kartu 1: foto', 'image', 'hero-kelas.jpg' ),
			'layanan_2_nama'  => array( 'Kartu 2: nama', 'text', 'Pendaftaran' ),
			'layanan_2_untuk' => array( 'Kartu 2: keterangan', 'text', 'Untuk calon mahasiswa' ),
			'layanan_2_url'   => array( 'Kartu 2: tautan', 'url', '/daftar/' ),
			'layanan_2_foto'  => array( 'Kartu 2: foto', 'image', 'about-mahasiswa.jpg' ),
			'layanan_3_nama'  => array( 'Kartu 3: nama', 'text', 'PPKIP' ),
			'layanan_3_untuk' => array( 'Kartu 3: keterangan', 'text', 'Untuk publik dan mitra' ),
			'layanan_3_url'   => array( 'Kartu 3: tautan', 'url', '/riset/ppkip/' ),
			'layanan_3_foto'  => array( 'Kartu 3: foto', 'image', 'news-kraton.jpg' ),
			'layanan_4_nama'  => array( 'Kartu 4: nama', 'text', 'Alumni' ),
			'layanan_4_untuk' => array( 'Kartu 4: keterangan', 'text', 'Untuk alumni' ),
			'layanan_4_url'   => array( 'Kartu 4: tautan', 'url', '/mahasiswa/alumni-karier/' ),
			'layanan_4_foto'  => array( 'Kartu 4: foto', 'image', 'alumni-cpns.jpg' ),
		) ),
		'highlight' => array( 'Beranda: Highlight', array(
			'highlight_show'  => $show,
			'highlight_judul' => array( 'Judul', 'text', 'Highlight' ),
			'highlight_jumlah' => array( 'Jumlah banner (dari Pos berkategori Highlight, terbaru dulu)', 'number', 5 ),
		) ),
		'sambutan'  => array( 'Beranda: Sekapur sirih', array(
			'sambutan_show'    => $show,
			'sambutan_kicker'  => array( 'Label kecil', 'text', 'Sekapur sirih' ),
			'sambutan_judul'   => array( 'Judul', 'text', 'Selamat datang di Administrasi Publik UNISA' ),
			'sambutan_isi'     => array( 'Isi sambutan (pisahkan paragraf dengan baris kosong)', 'textarea', "Assalamu'alaikum warahmatullahi wabarakatuh.\n\nProgram Studi S1 Administrasi Publik menyiapkan mahasiswa untuk memahami cara pemerintah dan organisasi publik bekerja, lalu ikut memperbaikinya. Kekhasan kami ada pada tata kelola dan kebijakan kesehatan masyarakat, sejalan dengan keunggulan UNISA di bidang kesehatan.\n\nBelajar di sini tidak berhenti di ruang kelas. Mahasiswa terlibat dalam pendampingan kalurahan, riset bersama dosen, dan kerja sama dengan pemerintah daerah serta mitra luar negeri. Kami mengundang calon mahasiswa, alumni, dan mitra untuk tumbuh bersama kami.\n\nWassalamu'alaikum warahmatullahi wabarakatuh." ),
			'sambutan_nama'    => array( 'Nama ketua prodi', 'text', 'Erni Saharuddin, S.Sos., MPA.' ),
			'sambutan_jabatan' => array( 'Jabatan', 'text', 'Ketua Program Studi S1 Administrasi Publik' ),
			'sambutan_foto'    => array( 'Foto', 'image', 'kaprodi.webp' ),
		) ),
		'profil'    => array( 'Beranda: Profil', array(
			'profil_show'    => $show,
			'profil_kicker'  => array( 'Label kecil', 'text', 'Tentang prodi' ),
			'profil_judul'   => array( 'Judul', 'text', 'Belajar mengurus urusan publik, di kelas dan di lapangan.' ),
			'profil_isi'     => array( 'Pengantar', 'textarea', 'Administrasi Publik mempelajari cara pemerintah dan organisasi publik membuat keputusan, melayani warga, dan mengelola sumber daya. Di UNISA, kajian itu diperkaya dengan persoalan kesehatan masyarakat, dan teori di kelas langsung diuji lewat kegiatan bersama pemerintah dan masyarakat.' ),
			'profil_foto'    => array( 'Foto', 'image', 'about-mahasiswa.jpg' ),
			'profil_1_ikon'  => array( 'Poin 1: ikon', $icons, 'kesehatan' ),
			'profil_1_judul' => array( 'Poin 1: judul', 'text', 'Kekhasan kebijakan kesehatan' ),
			'profil_1_ket'   => array( 'Poin 1: keterangan', 'textarea', 'Tata kelola dan kebijakan kesehatan masyarakat, didukung keunggulan UNISA di bidang kesehatan.' ),
			'profil_2_ikon'  => array( 'Poin 2: ikon', $icons, 'perisai' ),
			'profil_2_judul' => array( 'Poin 2: judul', 'text', 'Nilai Islam berkemajuan' ),
			'profil_2_ket'   => array( 'Poin 2: keterangan', 'textarea', "Etika pelayanan publik dibangun dari nilai keislaman dan ke-'Aisyiyahan." ),
			'profil_3_ikon'  => array( 'Poin 3: ikon', $icons, 'gedung' ),
			'profil_3_judul' => array( 'Poin 3: judul', 'text', 'Praktik di desa dan daerah' ),
			'profil_3_ket'   => array( 'Poin 3: keterangan', 'textarea', 'Pendampingan kalurahan, kerja sama pemerintah daerah, dan program DESA-TECH.' ),
			'profil_4_ikon'  => array( 'Poin 4: ikon', $icons, 'dunia' ),
			'profil_4_judul' => array( 'Poin 4: judul', 'text', 'Jejaring internasional' ),
			'profil_4_ket'   => array( 'Poin 4: keterangan', 'textarea', 'Kegiatan akademik bersama mitra luar negeri, termasuk Mindanao State University.' ),
		) ),
		'jalur'     => array( 'Beranda: Jalur kuliah', array(
			'jalur_show'     => $show,
			'jalur_kicker'   => array( 'Label kecil', 'text', 'Jalur kuliah' ),
			'jalur_judul'    => array( 'Judul', 'text', 'Pilih jalur yang sesuai dengan kondisimu' ),
			'jalur_isi'      => array( 'Pengantar', 'textarea', 'Baru lulus sekolah atau sudah bekerja, keduanya bisa kuliah di Administrasi Publik UNISA.' ),
			'jalur_1_tag'    => array( 'Jalur 1: label', 'text', 'Lulusan SMA/SMK/MA' ),
			'jalur_1_judul'  => array( 'Jalur 1: nama', 'text', 'Program Reguler' ),
			'jalur_1_ket'    => array( 'Jalur 1: keterangan', 'textarea', 'Kuliah delapan semester dengan pembelajaran berbasis kasus, proyek, dan praktik di lapangan.' ),
			'jalur_1_poin'   => array( 'Jalur 1: poin (satu per baris)', 'textarea', "Untuk lulusan SMA/SMK/MA\n145 SKS, gelar S.A.P.\nPraktik Kerja Lapangan dan KKN" ),
			'jalur_1_tombol' => array( 'Jalur 1: teks tombol', 'text', 'Info jalur Reguler' ),
			'jalur_1_url'    => array( 'Jalur 1: tautan (kosong = halaman Pendaftaran)', 'url', '/akademik/jalur-reguler/' ),
			'jalur_2_tag'    => array( 'Jalur 2: label', 'text', 'Sudah bekerja' ),
			'jalur_2_judul'  => array( 'Jalur 2: nama', 'text', 'Program RPL' ),
			'jalur_2_ket'    => array( 'Jalur 2: keterangan', 'textarea', 'Rekognisi Pembelajaran Lampau. Pengalaman kerjamu diakui sebagai bagian dari beban studi.' ),
			'jalur_2_poin'   => array( 'Jalur 2: poin (satu per baris)', 'textarea', "Untuk pekerja yang belum sarjana\nPengalaman kerja dihitung\nKelas khusus RPL" ),
			'jalur_2_tombol' => array( 'Jalur 2: teks tombol', 'text', 'Info jalur RPL' ),
			'jalur_2_url'    => array( 'Jalur 2: tautan (kosong = halaman Pendaftaran)', 'url', '/akademik/jalur-rpl/' ),
		) ),
		'karier'    => array( 'Beranda: Prospek lulusan', array(
			'karier_show'   => $show,
			'karier_kicker' => array( 'Label kecil', 'text', 'Prospek lulusan' ),
			'karier_judul'  => array( 'Judul', 'text', 'Lulus jadi apa?' ),
			'karier_isi'    => array( 'Pengantar', 'textarea', 'Lulusan bekerja di pemerintah pusat dan daerah, BUMN dan BUMD, konsultan sektor publik, perbankan, LSM, atau membangun usaha sendiri.' ),
			'karier_daftar' => array( 'Daftar profesi (satu per baris: Profesi | Keterangan)', 'textarea', "Administrator publik | Mengelola organisasi dan program di instansi pemerintah.\nAnalis kebijakan | Menyusun dan mengevaluasi kebijakan berbasis data.\nPelaksana urusan publik | Menjalankan layanan yang langsung dirasakan warga.\nPeneliti administrasi | Di lembaga riset, think tank, dan perguruan tinggi.\nWirausaha | Membangun usaha dan inisiatif yang berdampak bagi publik." ),
			'karier_foto'   => array( 'Foto profesi 1', 'image', 'alumni-cpns.jpg' ),
			'karier_foto_2' => array( 'Foto profesi 2', 'image', 'news-kraton.jpg' ),
			'karier_foto_3' => array( 'Foto profesi 3', 'image', 'news-msu.jpg' ),
			'karier_foto_4' => array( 'Foto profesi 4', 'image', 'prestasi-esai.jpg' ),
			'karier_foto_5' => array( 'Foto profesi 5', 'image', 'hero-desatech.jpg' ),
		) ),
		'dosen'     => array( 'Beranda: Dosen', array(
			'dosen_show'   => $hide,
			'dosen_kicker' => array( 'Label kecil', 'text', 'Dosen' ),
			'dosen_judul'  => array( 'Judul', 'text', 'Belajar langsung dari peneliti' ),
			'dosen_isi'    => array( 'Pengantar', 'textarea', 'Sebelas dosen tetap dengan bidang kajian kebijakan publik, kebijakan kesehatan masyarakat, pelayanan publik, tata kelola organisasi, dan e-government.' ),
		) ),
		'kabar'     => array( 'Beranda: Kabar', array(
			'kabar_show'   => $show,
			'kabar_kicker' => array( 'Label kecil', 'text', 'Kabar AP UNISA' ),
			'kabar_judul'  => array( 'Judul', 'text', 'Prestasi, cerita, dan kegiatan terbaru' ),
		) ),
		'publikasi' => array( 'Beranda: Publikasi', array(
			'publikasi_show'   => $hide,
			'publikasi_kicker' => array( 'Label kecil', 'text', 'Riset' ),
			'publikasi_judul'  => array( 'Judul', 'text', 'Publikasi dosen dan mahasiswa' ),
			'publikasi_isi'    => array( 'Pengantar', 'textarea', 'Karya ilmiah terbaru dari dosen dan mahasiswa yang terbit di jurnal.' ),
		) ),
		'ppkip'     => array( 'Beranda: Banner PPKIP', array(
			'ppkip_show'     => $hide,
			'ppkip_kicker'   => array( 'Label kecil', 'text', 'PPKIP' ),
			'ppkip_judul'    => array( 'Judul', 'text', 'Butuh partner kolaborasi riset, pengabdian, dan peningkatan kapasitas?' ),
			'ppkip_isi'      => array( 'Keterangan', 'textarea', 'PPKIP siap memberikan dampak pada pengembangan ilmu, profesionalitas, dan kesejahteraan masyarakat.' ),
			'ppkip_tombol_1' => array( 'Tombol 1: teks', 'text', 'Ajak berkolaborasi' ),
			'ppkip_url_1'    => array( 'Tombol 1: tautan (kosong = WhatsApp prodi)', 'url', '' ),
			'ppkip_tombol_2' => array( 'Tombol 2: teks', 'text', 'Lihat kegiatan PPKIP' ),
			'ppkip_url_2'    => array( 'Tombol 2: tautan', 'url', '/pkkip-prodi-administrasi-publik-unisa-yogyakarta-fasilitasi-seleksi-pamong-kalurahan-sumberrahayu/' ),
		) ),
		'alumni'    => array( 'Beranda: Alumni dan mitra', array(
			'alumni_show'   => $show,
			'alumni_kicker' => array( 'Label kecil', 'text', 'Kata alumni' ),
			'alumni_judul'  => array( 'Judul', 'text', 'Dari kampus ke pelayanan publik' ),
			'mitra_judul'   => array( 'Judul deretan logo mitra', 'text', 'Mitra kerja sama' ),
		) ),
		'pmb'       => array( 'Halaman Pendaftaran (PMB)', array(
			'pmb_tombol'      => array( 'Teks tombol ke situs PMB', 'text', 'Daftar di situs PMB' ),
			'pmb_gelombang'   => array( 'Nama gelombang', 'text', 'Gelombang Khusus' ),
			'pmb_tahun'       => array( 'Tahun akademik', 'text', '2027/2028' ),
			'pmb_mulai'       => array( 'Gelombang dibuka', 'date', '2026-10-09' ),
			'pmb_selesai'     => array( 'Gelombang ditutup (setelah lewat, jadwalnya tidak tampil lagi)', 'date', '2027-01-14' ),
			'pmb_alur'        => array( 'Alur (satu per baris: Langkah | Keterangan)', 'textarea', "Buat akun | Buka situs PMB, isi data diri dengan nomor HP dan email aktif, lalu klik Mendaftar.\nBayar biaya pendaftaran | Lewat bank mitra UNISA.\nLengkapi formulir | Masuk lagi ke situs PMB, isi formulir, lalu unggah berkas persyaratan.\nTunggu verifikasi | Tim Admisi memeriksa berkasmu.\nCek pengumuman | Hasilnya diumumkan sesuai jalur dan jadwal yang kamu pilih." ),
			'pmb_syarat'      => array( 'Berkas yang disiapkan (satu per baris)', 'textarea', "KTP atau Kartu Keluarga\nFoto formal berwarna terbaru\nSurat keterangan sehat dari rumah sakit pemerintah, puskesmas, RS PKU Muhammadiyah, atau klinik kampus UNISA" ),
			'pmb_seleksi'     => array( 'Pilihan seleksi (satu per baris: Nama | Keterangan)', 'textarea', "Jalur tes | Tes Potensi Akademik berbasis komputer, secara daring atau di kampus.\nJalur tanpa tes | Memakai dokumen pendukung seperti ijazah atau sertifikat prestasi.\nJalur beasiswa | Seleksi dan jadwalnya mengikuti beasiswa yang dipilih.\nSBMPTMu | Seleksi bersama perguruan tinggi Muhammadiyah dan 'Aisyiyah." ),
			'biaya_ket'       => array( 'Keterangan biaya', 'textarea', 'Berlaku untuk Gelombang Khusus tahun akademik 2027/2028. Belum termasuk biaya wisuda dan konsumsi Pespama.' ),
			'biaya_baris'     => array( 'Biaya (satu per baris: Nama | Reguler | RPL)', 'textarea', "Biaya pendaftaran | Rp250.000 | Rp500.000\nPembayaran awal setelah diterima | Rp6.400.000 | Rp9.800.000\nSPP tetap per semester | Rp1.600.000 | Rp1.500.000\nSPP variabel per SKS | Rp150.000 | Rp150.000\nPerkiraan total sampai lulus | Rp41.600.000 | Rp25.400.000" ),
			'biaya_pdf_1'     => array( 'Rincian biaya Reguler: tautan PDF', 'url', 'https://pmb.unisayogya.ac.id/wp-content/uploads/2026/11/Biaya-Perkuliahan-TA-2027-2028-Gel-Khusus-S1-ADMINISTRASI-PUBLIK.pdf' ),
			'biaya_pdf_2'     => array( 'Rincian biaya RPL: tautan PDF', 'url', 'https://pmb.unisayogya.ac.id/wp-content/uploads/2026/11/Biaya-Perkuliahan-TA-2027-2028-Gel-Khusus-S1-ADMINISTRASI-PUBLIK-RPL.pdf' ),
			'beasiswa_ket'    => array( 'Keterangan beasiswa', 'textarea', 'Enam beasiswa UNISA Yogyakarta yang dibuka di Gelombang Khusus.' ),
			'beasiswa_daftar' => array( 'Daftar beasiswa (satu per baris)', 'textarea', "Beasiswa Prestasi\nBeasiswa Hafidz\nBeasiswa Kemitraan\nBeasiswa Ikatan Persyarikatan (BIP)\nBeasiswa Influencer\nBeasiswa Civitas" ),
			'beasiswa_url'    => array( 'Tautan syarat beasiswa', 'url', 'https://pmb.unisayogya.ac.id/beasiswa/' ),
		) ),
		'cta'       => array( 'Ajakan mendaftar (bawah halaman)', array(
			'cta_show'  => $show,
			'cta_judul' => array( 'Judul', 'text', 'Siap kuliah di Administrasi Publik UNISA?' ),
			'cta_isi'   => array( 'Keterangan', 'textarea', 'Pendaftaran dibuka melalui PMB UNISA Yogyakarta. Ada pertanyaan soal jalur, biaya, atau beasiswa? Tanyakan langsung ke admin prodi.' ),
			'cta_wa'    => array( 'Teks tombol WhatsApp', 'text', 'Tanya via WhatsApp' ),
		) ),
	);
	return $schema;
}

/** Nilai pengaturan (belum di-escape). */
function apu( $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array();
		foreach ( apu_schema() as $section ) {
			foreach ( $section[1] as $k => $f ) {
				$defaults[ $k ] = 'image' === $f[1] ? 0 : $f[2];
			}
		}
	}
	return get_theme_mod( "apu_$key", $defaults[ $key ] ?? '' );
}
