<?php
/**
 * Profil dosen: daftar dosen lain di kiri, kartu identitas, rincian, lalu publikasi. Kolom yang kosong tidak ditampilkan.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$id     = get_the_ID();
	$list   = apu_page_url( 'dosen' );
	$locked = post_password_required();
	$email  = $locked ? '' : apu_meta( 'email' );
	$nomor  = $locked ? array() : array_filter( array( 'NIDN' => apu_meta( 'nidn' ), 'NIP/NIY' => apu_meta( 'nip' ) ) );
	$rows   = $locked ? array() : array_filter( array(
		'Jabatan fungsional' => array_filter( array( apu_meta( 'fungsional' ) ) ),
		'Bidang kajian'      => array_map( 'ucfirst', array_filter( array_map( 'trim', explode( ',', (string) apu_meta( 'bidang' ) ) ) ) ),
		'Riwayat pendidikan' => array_filter( array_map( 'trim', explode( "\n", (string) apu_meta( 'pendidikan' ) ) ) ),
	) );
	$others = apu_dosen_list();
	$pubs   = $locked ? array() : apu_dosen_pubs( get_the_title() );
	?>
<div class="wrap lecturer">
  <div class="lecturer-main">
    <?php if ( $locked ) : ?>
    <header class="lecturer-card">
      <div><h1><?php echo esc_html( get_the_title() ); ?></h1></div>
    </header>
    <div class="entry"><?php echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- keluaran resmi WordPress. ?></div>
    <?php else : ?>
    <header class="lecturer-card">
      <?php if ( has_post_thumbnail() ) : ?><div class="photo"><?php the_post_thumbnail( 'large', array( 'loading' => false, 'sizes' => '(max-width: 620px) 90vw, 240px' ) ); ?></div><?php endif; ?>
      <div>
        <h1><?php echo esc_html( get_the_title() ); ?></h1>
        <?php if ( apu_meta( 'jabatan' ) ) : ?><p class="lead"><?php echo esc_html( apu_meta( 'jabatan' ) ); ?></p><?php endif; ?>
        <?php if ( $nomor ) : ?><p class="nomor"><?php foreach ( $nomor as $label => $v ) : ?><span><?php echo esc_html( "$label: $v" ); ?></span><?php endforeach; ?></p><?php endif; ?>
        <div class="row">
          <?php if ( $email ) : ?><a class="btn btn-primary" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>">Email</a><?php endif; ?>
          <?php apu_button( 'Google Scholar', apu_meta( 'scholar' ) ); ?>
          <?php apu_button( 'SINTA', apu_meta( 'sinta' ) ); ?>
        </div>
      </div>
    </header>
    <?php if ( $rows ) : ?>
    <dl class="lecturer-data">
      <?php foreach ( $rows as $label => $items ) : ?>
      <div><dt><?php echo esc_html( $label ); ?></dt><dd><?php if ( count( $items ) > 1 ) : ?><ul><?php foreach ( $items as $v ) : ?><li><?php echo esc_html( $v ); ?></li><?php endforeach; ?></ul><?php else : echo esc_html( reset( $items ) ); endif; ?></dd></div>
      <?php endforeach; ?>
    </dl>
    <?php endif; ?>
    <?php if ( '' !== trim( get_the_content() ) ) : ?><div class="entry"><?php the_content(); ?></div><?php endif; ?>
    <?php if ( $pubs ) : ?>
    <section class="lecturer-pubs" aria-labelledby="pub-h">
      <h2 id="pub-h">Publikasi</h2>
      <ul class="pubs">
        <?php
        global $post;
        foreach ( $pubs as $post ) { // phpcs:ignore
          setup_postdata( $post );
          get_template_part( 'template-parts/card-publikasi' );
        }
        wp_reset_postdata();
        ?>
      </ul>
    </section>
    <?php endif; ?>
    <?php endif; ?>
  </div>
  <nav class="side-nav" aria-label="Dosen lain">
    <?php if ( $list ) : ?><p><a class="back" href="<?php echo esc_url( $list ); ?>"><?php echo apu_icon( 'kiri' ); // phpcs:ignore ?>Semua dosen</a></p><?php endif; ?>
    <ul>
      <?php foreach ( $others as $o ) : ?>
      <li><a href="<?php echo esc_url( get_permalink( $o ) ); ?>"<?php echo $o->ID === $id ? ' aria-current="page"' : ''; ?>><?php echo esc_html( get_the_title( $o ) ); ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>
</div>
	<?php
endwhile;
get_footer();
