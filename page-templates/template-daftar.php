<?php
/**
 * Template Name: Pendaftaran
 *
 * Halaman pendaratan PMB milik prodi. Semua tombol "Daftar" di situs ke sini dulu, lalu dari sini ke situs PMB.
 * Jadwal, biaya, alur, dan beasiswa diisi di Sesuaikan > Halaman Pendaftaran (PMB); tanya jawab dari subhalaman "faq".
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$wave  = apu_wave();
	$pairs = function ( $key ) { // "Judul | Keterangan" per baris.
		return array_map( function ( $line ) {
			return array_pad( array_map( 'trim', explode( '|', $line ) ), 3, '' );
		}, apu_lines( apu( $key ) ) );
	};
	$faq = get_page_by_path( get_page_uri() . '/faq' );
	?>
<header class="page-head pmb-head">
  <div class="wrap">
    <div>
      <h1><?php echo esc_html( get_the_title() ); ?></h1>
      <?php if ( has_excerpt() && ! post_password_required() ) : ?><p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
      <div class="row"><?php apu_button( apu( 'pmb_tombol' ), apu( 'pmb_url' ) ); ?><?php apu_button( apu( 'cta_wa' ), apu_wa_url(), 'btn-ghost' ); ?></div>
    </div>
    <div class="pmb-wave">
      <?php if ( $wave ) : ?>
      <p class="pmb-status"><?php echo esc_html( $wave['status'] ); ?></p>
      <h2><?php echo esc_html( apu( 'pmb_gelombang' ) ); ?></h2>
      <p><?php echo esc_html( $wave['date'] ); ?></p>
      <?php else : ?>
      <h2>Jadwal gelombang berikutnya</h2>
      <p>Lihat jadwal terbaru di <a href="<?php echo esc_url( apu_pmb_url() ); ?>">situs PMB UNISA Yogyakarta</a>.</p>
      <?php endif; ?>
      <?php if ( apu( 'pmb_tahun' ) ) : ?><p>Tahun akademik <?php echo esc_html( apu( 'pmb_tahun' ) ); ?></p><?php endif; ?>
    </div>
  </div>
</header>
	<?php
	apu_page_content();
	get_template_part( 'template-parts/home/jalur', null, array( 'page' => true ) );
	$biaya = $pairs( 'biaya_baris' );
	if ( $biaya ) :
		?>
<section class="sec" id="biaya">
  <div class="wrap pmb-cost">
    <h2>Biaya kuliah</h2>
    <p class="pmb-sub"><?php echo esc_html( apu( 'biaya_ket' ) ); ?></p>
    <table>
      <thead><tr><td></td><th scope="col">Reguler</th><th scope="col">RPL</th></tr></thead>
      <tbody>
        <?php foreach ( $biaya as $r ) : ?>
        <tr><th scope="row"><?php echo esc_html( $r[0] ); ?></th><td data-l="Reguler"><?php echo esc_html( $r[1] ); ?></td><td data-l="RPL"><?php echo esc_html( $r[2] ); ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="pmb-links"><?php apu_button( 'Rincian biaya Reguler (PDF)', apu( 'biaya_pdf_1' ), 'btn-line' ); ?><?php apu_button( 'Rincian biaya RPL (PDF)', apu( 'biaya_pdf_2' ), 'btn-line' ); ?></div>
  </div>
</section>
	<?php endif; ?>
<section class="sec soft" id="alur">
  <div class="wrap pmb-how">
    <div>
      <h2>Alur pendaftaran</h2>
      <ol class="pmb-steps"><?php foreach ( $pairs( 'pmb_alur' ) as $r ) : ?><li><h3><?php echo esc_html( $r[0] ); ?></h3><p><?php echo esc_html( $r[1] ); ?></p></li><?php endforeach; ?></ol>
    </div>
    <div class="pmb-need">
      <h3>Berkas yang disiapkan</h3>
      <ul><?php foreach ( apu_lines( apu( 'pmb_syarat' ) ) as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
      <h3>Pilihan seleksi</h3>
      <dl><?php foreach ( $pairs( 'pmb_seleksi' ) as $r ) : ?><dt><?php echo esc_html( $r[0] ); ?></dt><dd><?php echo esc_html( $r[1] ); ?></dd><?php endforeach; ?></dl>
    </div>
  </div>
</section>
	<?php
	get_template_part( 'template-parts/home/profil', null, array( 'page' => true ) );
	if ( apu_lines( apu( 'beasiswa_daftar' ) ) ) :
		?>
<section class="sec soft" id="beasiswa">
  <div class="wrap pmb-split">
    <div>
      <h2>Beasiswa</h2>
      <p class="pmb-sub"><?php echo esc_html( apu( 'beasiswa_ket' ) ); ?></p>
      <p class="pmb-links"><?php apu_button( 'Syarat beasiswa di situs PMB', apu( 'beasiswa_url' ), 'btn-line' ); ?></p>
    </div>
    <ul class="pmb-grants"><?php foreach ( apu_lines( apu( 'beasiswa_daftar' ) ) as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
  </div>
</section>
	<?php endif; ?>
	<?php if ( $faq && 'publish' === $faq->post_status && ! post_password_required( $faq ) && trim( $faq->post_content ) ) : ?>
<section class="sec" id="faq">
  <div class="wrap pmb-split">
    <h2><?php echo esc_html( get_the_title( $faq ) ); ?></h2>
    <div class="entry"><?php echo apply_filters( 'the_content', get_the_content( null, false, $faq ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- API WordPress menegakkan password dan KSES. ?></div>
  </div>
</section>
		<?php
	endif;
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
