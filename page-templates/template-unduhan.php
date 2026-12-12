<?php
/**
 * Template Name: Unduhan dokumen
 *
 * Isi halaman, diikuti semua dokumen dari menu Dokumen, dikelompokkan per jenis. Dokumen tanpa berkas atau tautan tidak ditampilkan.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	apu_page_content();
	$groups = apu_dokumen_groups();
	?>
<div class="wrap list-page docs">
  <?php if ( $groups ) : ?>
  <div class="docs-find" hidden>
    <label for="cari-dokumen">Cari dokumen</label>
    <input type="search" id="cari-dokumen" placeholder="Contoh: template skripsi" autocomplete="off">
    <p class="docs-count" role="status"></p>
  </div>
    <?php foreach ( $groups as $name => $docs ) : ?>
  <section class="docs-group">
    <h2><?php echo esc_html( $name ); ?></h2>
    <ul>
      <?php foreach ( $docs as $d ) : ?>
      <li>
        <span class="docs-type" aria-hidden="true"><?php echo esc_html( $d['type'] ); ?></span>
        <div><h3><a href="<?php echo esc_url( $d['view'] ); ?>"><?php echo esc_html( $d['title'] ); ?></a></h3><?php if ( $d['desc'] ) : ?><p><?php echo esc_html( $d['desc'] ); ?></p><?php endif; ?><p class="docs-meta"><?php echo esc_html( implode( ' · ', array_filter( array( 'WEB' === $d['type'] ? 'Tautan' : $d['type'], $d['size'], 'Diperbarui ' . $d['date'] ) ) ) ); ?></p></div>
        <a class="btn btn-line" href="<?php echo esc_url( $d['url'] ); ?>"<?php echo $d['local'] ? ' download' : ''; ?>><?php echo $d['download'] ? 'Unduh' : 'Buka'; ?><span class="sr"> <?php echo esc_html( $d['title'] ); ?></span></a>
      </li>
      <?php endforeach; ?>
    </ul>
  </section>
    <?php endforeach; ?>
  <p class="empty docs-none" hidden>Dokumen tidak ditemukan. Coba kata lain<?php if ( apu_wa_url() ) : ?> atau <a href="<?php echo esc_url( apu_wa_url() ); ?>">tanyakan ke admin prodi</a><?php endif; ?>.</p>
  <?php else : ?><p class="empty">Belum ada dokumen yang bisa diunduh.</p><?php endif; ?>
</div>
	<?php
endwhile;
get_footer();
