<?php
/**
 * Accordion profesi. Desktop: profesi yang dibuka mengganti foto di kiri. Ponsel: fotonya tampil di dalam profesi itu.
 * Foto ke-N dipasangkan dengan baris ke-N di daftar profesi.
 */
defined( 'ABSPATH' ) || exit;
if ( ! apu( 'karier_show' ) && empty( $args['page'] ) ) {
	return;
}
$alt  = array( 'Alumni Administrasi Publik UNISA berseragam Korpri', 'Pertemuan prodi dengan Kemantren Kraton', 'Pengabdian masyarakat internasional bersama Mindanao State University', 'Mahasiswa peraih Bronze Medal kompetisi karya tulis esai', 'Pelatihan DESA-TECH untuk warga di Gunungkidul' );
$jobs = array();
foreach ( apu_lines( apu( 'karier_daftar' ) ) as $i => $line ) {
	$p      = array_map( 'trim', explode( '|', $line, 2 ) );
	$key    = 0 === $i ? 'karier_foto' : 'karier_foto_' . ( $i + 1 );
	$jobs[] = array( $p[0], $p[1] ?? '', $i < 5 ? apu_image( $key, array( 'alt' => $alt[ $i ], 'sizes' => '(max-width: 860px) 90vw, 600px' ) ) : '' );
}
?>
<section class="sec" id="karier">
  <div class="wrap">
    <?php apu_kicker( apu( 'karier_kicker' ) ); ?>
    <h2><?php echo esc_html( apu( 'karier_judul' ) ); ?></h2>
    <p class="intro careers-intro"><?php echo esc_html( apu( 'karier_isi' ) ); ?></p>
    <div class="careers">
      <div class="careers-stage">
        <?php foreach ( $jobs as $i => $job ) : ?>
        <div<?php echo 0 === $i ? ' class="is-on"' : ' aria-hidden="true"'; ?>><?php echo $job[2]; // phpcs:ignore ?></div>
        <?php endforeach; ?>
      </div>
      <div class="careers-list">
        <?php foreach ( $jobs as $i => $job ) : ?>
        <details name="karier"<?php echo 0 === $i ? ' open' : ''; ?>>
          <summary><?php echo esc_html( $job[0] ); ?></summary>
          <div class="careers-body"><p><?php echo esc_html( $job[1] ); ?></p><?php echo $job[2]; // phpcs:ignore ?></div>
        </details>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
