<?php
defined( 'ABSPATH' ) || exit;
$q = apu_items( 'apu_slide' );
$n = $q->post_count;
if ( ! $n ) : // Belum ada slide: tampilkan hero sederhana supaya beranda tetap punya judul. ?>
<header class="page-head"><div class="wrap"><h1><?php bloginfo( 'name' ); ?></h1><p class="lead"><?php bloginfo( 'description' ); ?></p></div></header>
<?php return; endif; ?>
<section class="hs" aria-roledescription="carousel" aria-label="Sorotan program studi">
  <div class="hs-track">
    <?php
    $i = 0;
    while ( $q->have_posts() ) :
      $q->the_post();
      $on    = 0 === $i;
      $tag   = $on ? 'h1' : 'h2';
      $img   = array( 'alt' => '', 'sizes' => '(max-width: 860px) 100vw, 48vw', 'loading' => $on ? false : 'lazy' );
      if ( $on ) {
        $img['fetchpriority'] = 'high';
      }
      ?>
    <article class="hs-slide<?php echo $on ? ' is-on' : ''; ?>" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $i + 1 ) . " dari $n" ); ?>"<?php echo $on ? '' : ' aria-hidden="true"'; ?>>
      <figure class="hs-media"><?php the_post_thumbnail( '1536x1536', $img ); ?><?php if ( apu_meta( 'caption' ) ) : ?><figcaption><?php echo esc_html( apu_meta( 'caption' ) ); ?></figcaption><?php endif; ?></figure>
      <div class="wrap hs-body">
        <?php apu_kicker( apu_meta( 'kicker' ) ); ?>
        <<?php echo $tag; // phpcs:ignore ?> class="hs-title"><?php echo esc_html( get_the_title() ); ?></<?php echo $tag; // phpcs:ignore ?>>
        <?php if ( has_excerpt() && ! post_password_required() ) : ?><p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
        <div class="row">
          <?php apu_button( apu_meta( 'tombol_1' ), apu_meta( 'url_1' ) ); ?>
          <?php apu_button( apu_meta( 'tombol_2' ), apu_meta( 'url_2' ), 'btn-ghost' ); ?>
        </div>
        <?php $apu_accr = get_template_directory() . '/assets/img/akreditasi.svg'; if ( apu_meta( 'akreditasi' ) && apu( 'akre_judul' ) ) : ?>
        <div class="accr"><?php if ( is_file( $apu_accr ) ) { echo file_get_contents( $apu_accr ); } // phpcs:ignore ?><div><b><?php echo esc_html( apu( 'akre_judul' ) ); ?></b><?php echo esc_html( apu( 'akre_ket' ) ); ?></div></div>
        <?php endif; ?>
      </div>
    </article>
      <?php
      ++$i;
    endwhile;
    wp_reset_postdata();
    ?>
  </div>
  <?php if ( $n > 1 ) : ?>
  <div class="wrap hs-ui">
    <div class="hs-dots" role="group" aria-label="Pilih slide">
      <?php for ( $i = 1; $i <= $n; $i++ ) : ?>
      <button type="button" aria-current="<?php echo 1 === $i ? 'true' : 'false'; ?>" aria-label="Slide <?php echo (int) $i; ?>"><i></i></button>
      <?php endfor; ?>
    </div>
    <div class="hs-ctrl">
      <button type="button" class="hs-btn" data-dir="-1" aria-label="Slide sebelumnya"><?php echo apu_icon( 'kiri' ); // phpcs:ignore ?></button>
      <button type="button" class="hs-btn" id="hsPause" aria-label="Jeda slide"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg></button>
      <button type="button" class="hs-btn" data-dir="1" aria-label="Slide berikutnya"><?php echo apu_icon( 'kanan' ); // phpcs:ignore ?></button>
    </div>
  </div>
  <?php endif; ?>
</section>
