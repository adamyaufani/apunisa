<?php
defined( 'ABSPATH' ) || exit;
$url = apu_meta( 'url' );
?>
<li class="pub fade"><span class="yr"><?php echo esc_html( apu_meta( 'tahun' ) ); ?></span><h3><?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( get_the_title() ); ?></a><?php else : echo esc_html( get_the_title() ); endif; ?></h3><p><?php echo esc_html( apu_meta( 'penulis' ) ); ?><?php if ( apu_meta( 'jurnal' ) ) : ?> · <cite><?php echo esc_html( apu_meta( 'jurnal' ) ); ?></cite> <?php echo esc_html( apu_meta( 'volume' ) ); endif; ?></p></li>
