<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Langsung ke isi</a>
<?php get_template_part( 'template-parts/ticker' ); ?>

<header class="nav">
  <div class="wrap">
    <?php apu_brand( 'logo' ); ?>
    <nav aria-label="Menu utama">
      <?php wp_nav_menu( array( 'theme_location' => 'utama', 'container' => false, 'menu_class' => 'menu', 'depth' => 2, 'fallback_cb' => 'apu_default_menu', 'walker' => new Apu_Mega_Walker() ) ); ?>
      <?php echo apu_lang_switcher(); // phpcs:ignore WordPress.Security.EscapeOutput -- keluaran shortcode GTranslate ?>
    </nav>
    <div class="nav-cta">
      <?php apu_button( apu( 'pmb_label' ), apu_daftar_url() ); ?>
      <?php wp_nav_menu( array( 'theme_location' => 'daftar', 'container' => false, 'menu_class' => 'sub-menu', 'menu_id' => 'menu-daftar', 'depth' => 1, 'fallback_cb' => false ) ); ?>
    </div>
    <button class="burger" id="burger" aria-label="Buka menu" aria-expanded="false" aria-controls="drawer">
      <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
  </div>
</header>

<div class="drawer" id="drawer" role="dialog" aria-modal="true" aria-label="Menu" hidden>
  <button class="close" id="closeDrawer">Tutup</button>
  <?php wp_nav_menu( array( 'theme_location' => 'utama', 'container' => false, 'menu_class' => 'drawer-menu', 'menu_id' => 'drawer-menu', 'depth' => 2, 'fallback_cb' => 'apu_default_menu' ) ); ?>
  <?php get_search_form(); ?>
  <?php apu_button( apu( 'pmb_label' ), apu_daftar_url() ); ?>
</div>

<main id="main">
