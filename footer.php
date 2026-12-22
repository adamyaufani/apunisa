<?php
defined( 'ABSPATH' ) || exit;
apu_page_end();
?>
</main>

<footer class="site-footer" id="kontak">
  <div class="wrap">
    <div class="foot">
      <div>
        <?php apu_brand( 'logo_putih' ); ?>
        <address>
          <span><?php echo esc_html( apu( 'alamat' ) ); ?></span>
          <?php if ( apu( 'telepon' ) ) : ?><span>Telepon <?php echo esc_html( apu( 'telepon' ) ); ?></span><?php endif; ?>
          <?php if ( apu_wa_url() ) : ?><span>WhatsApp <a href="<?php echo esc_url( apu_wa_url() ); ?>"><?php echo esc_html( apu( 'wa' ) ); ?></a></span><?php endif; ?>
        </address>
      </div>
      <?php
      $apu_menus = get_nav_menu_locations();
      foreach ( array( 'footer-1', 'footer-2' ) as $apu_loc ) :
        if ( ! has_nav_menu( $apu_loc ) ) {
          continue;
        }
        $apu_menu = wp_get_nav_menu_object( $apu_menus[ $apu_loc ] ?? 0 );
        if ( ! $apu_menu || is_wp_error( $apu_menu ) ) {
          continue;
        }
        ?>
      <div>
        <h2 class="foot-h"><?php echo esc_html( $apu_menu->name ); ?></h2>
        <?php wp_nav_menu( array( 'theme_location' => $apu_loc, 'container' => false, 'menu_class' => 'foot-menu', 'depth' => 1 ) ); ?>
      </div>
      <?php endforeach; ?>
      <?php
      $apu_social = array_filter( array( 'Instagram' => apu( 'instagram' ), 'Facebook' => apu( 'facebook' ), 'YouTube' => apu( 'youtube' ) ) );
      if ( $apu_social ) :
        ?>
      <div>
        <h2 class="foot-h">Ikuti kami</h2>
        <ul>
          <?php foreach ( $apu_social as $apu_name => $apu_link ) : ?>
          <li><a href="<?php echo esc_url( $apu_link ); ?>"><?php echo esc_html( $apu_name ); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
    </div>
    <div class="legal"><span>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . apu( 'copyright' ) ); ?></span><?php the_privacy_policy_link( '<span>', '</span>' ); ?></div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
