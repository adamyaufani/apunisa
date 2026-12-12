<?php
defined( 'ABSPATH' ) || exit;
if ( ! apu( 'profil_show' ) && empty( $args['page'] ) ) {
	return;
}
$show_why = empty( $args['page'] ) && apu( 'unggulan_show' );
?>
<section class="sec" id="profil">
  <div class="wrap about">
    <?php if ( $show_why ) :
      $main = apu_url( apu( 'unggulan_url' ) );
      $tag  = $main ? 'a' : 'div';
      ?>
    <div class="about-side" id="unggulan">
      <h2 id="unggulan-h" class="about-why-h"><?php echo esc_html( apu( 'unggulan_judul' ) ); ?></h2>
      <<?php echo $tag . ( $main ? ' href="' . esc_url( $main ) . '"' : '' ); // phpcs:ignore ?> class="why-main">
        <?php if ( apu( 'unggulan_angka' ) ) : ?><span class="big"><b><?php echo esc_html( apu( 'unggulan_angka' ) ); ?></b> <small><?php echo esc_html( apu( 'unggulan_satuan' ) ); ?></small></span><?php endif; ?>
        <h3><?php echo esc_html( apu( 'unggulan_utama' ) ); ?></h3>
        <p><?php echo esc_html( apu( 'unggulan_ket' ) ); ?></p>
      </<?php echo $tag; // phpcs:ignore ?>>
      <figure class="photo"><?php echo apu_image( 'profil_foto', array( 'alt' => 'Mahasiswa Administrasi Publik UNISA Yogyakarta' ) ); // phpcs:ignore ?></figure>
    </div>
    <?php else : ?>
    <figure class="photo"><?php echo apu_image( 'profil_foto', array( 'alt' => 'Mahasiswa Administrasi Publik UNISA Yogyakarta' ) ); // phpcs:ignore ?></figure>
    <?php endif; ?>
    <div>
      <?php apu_kicker( apu( 'profil_kicker' ) ); ?>
      <h2><?php echo esc_html( apu( 'profil_judul' ) ); ?></h2>
      <div class="intro"><?php echo wp_kses_post( wpautop( apu( 'profil_isi' ) ) ); ?></div>
      <ul class="points">
        <?php
        for ( $i = 1; $i <= 4; $i++ ) :
          if ( ! apu( "profil_{$i}_judul" ) ) {
            continue;
          }
          ?>
        <li class="fade"><span class="ico"><?php echo apu_icon( apu( "profil_{$i}_ikon" ) ); // phpcs:ignore ?></span><div><h3><?php echo esc_html( apu( "profil_{$i}_judul" ) ); ?></h3><p><?php echo esc_html( apu( "profil_{$i}_ket" ) ); ?></p></div></li>
        <?php endfor; ?>
      </ul>
    </div>
  </div>
</section>
