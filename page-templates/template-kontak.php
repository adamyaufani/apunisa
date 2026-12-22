<?php
/**
 * Template Name: Kontak
 *
 * Alamat, telepon, WhatsApp, dan media sosial dari Sesuaikan. Isi halaman (misalnya formulir atau peta) tampil di bawahnya.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	?>
<div class="wrap contact">
  <dl>
    <?php if ( apu( 'alamat' ) ) : ?><dt>Alamat</dt><dd><?php echo esc_html( apu( 'alamat' ) ); ?><br><a href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( "Universitas 'Aisyiyah Yogyakarta, " . apu( 'alamat' ) ) ); ?>">Buka di Google Maps</a></dd><?php endif; ?>
    <?php if ( apu( 'telepon' ) ) : ?><dt>Telepon</dt><dd><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', apu( 'telepon' ) ) ); ?>"><?php echo esc_html( apu( 'telepon' ) ); ?></a></dd><?php endif; ?>
    <?php if ( apu_wa_url() ) : ?><dt>WhatsApp prodi</dt><dd><a href="<?php echo esc_url( apu_wa_url() ); ?>"><?php echo esc_html( apu( 'wa' ) ); ?></a></dd><?php endif; ?>
    <?php foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube' ) as $key => $label ) : ?>
      <?php if ( apu( $key ) ) : ?><dt><?php echo esc_html( $label ); ?></dt><dd><a href="<?php echo esc_url( apu( $key ) ); ?>"><?php echo esc_html( preg_replace( '#^https?://(www\.)?|/$#', '', apu( $key ) ) ); ?></a></dd><?php endif; ?>
    <?php endforeach; ?>
  </dl>
</div>
<?php if ( apu_wa_url() ) : ?>
<section class="soft ask" id="pertanyaan">
  <div class="wrap">
    <h2>Ada pertanyaan?</h2>
    <p>Tulis pertanyaanmu di sini. WhatsApp akan terbuka dengan pesan yang sudah terisi, tinggal kirim.</p>
    <?php // Formulir GET ke wa.me: tidak ada data yang disimpan di situs ini. ?>
    <form action="<?php echo esc_url( apu_wa_url() ); ?>" method="get">
      <label for="tanya">Pertanyaan</label>
      <textarea id="tanya" name="text" rows="5" required></textarea>
      <button type="submit" class="btn btn-primary">Kirim lewat WhatsApp</button>
    </form>
  </div>
</section>
<?php endif; ?>
<?php apu_page_content(); ?>
	<?php
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
