<?php
/**
 * Beranda. Urutan bagian mengikuti masukan klien; ubah urutannya di daftar ini.
 */
defined( 'ABSPATH' ) || exit;
get_header();
foreach ( array( 'hero', 'layanan', 'sambutan', 'profil', 'highlight', 'jalur', 'karier', 'kabar', 'dosen', 'publikasi', 'ppkip', 'alumni', 'fakta' ) as $apu_part ) {
	get_template_part( "template-parts/home/$apu_part" );
}
get_template_part( 'template-parts/cta' );
get_footer();
