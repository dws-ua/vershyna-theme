<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add('js');</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main">Перейти до змісту</a>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>
<header class="site-top" >
  <div class="wrap">
    <!-- Утиліті бар -->
    <div class="util-bar">
      <div class="util-left">
        <span class="util-phone">
          <svg class="ph ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
          +38 063 563 00 30 <small>· Оксана Анатоліївна</small>
        </span>
      </div>
      <div class="util-right">
        <div class="util-socials" aria-label="Соцмережі">
          <a href="#" aria-label="Facebook" title="Facebook"><svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.27c-1.24 0-1.63.77-1.63 1.56V12h2.77l-.44 2.89h-2.33v6.99A10 10 0 0 0 22 12Z"/></svg></a>
          <a href="#" aria-label="Instagram" title="Instagram"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
          <a href="#" aria-label="Telegram" title="Telegram"><svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M9.78 18.65 10.06 14.4l7.74-6.98c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42Z"/></svg></a>
        </div>
        <?php vrsh_lang_switch(); ?>
      </div>
    </div>

    <!-- Головна нав -->
    <nav class="main-nav">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand" aria-label="ВЕРШИНА — на головну">
        <img class="brand-logo" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/logo-mark.webp" width="360" height="210" alt="">
        <span class="brand-name">
          <b>ВЕРШИНА</b>
          <span>Початкова школа · Бровари</span>
        </span>
      </a>

      <ul class="nav-links">
<?php foreach ( vrsh_nav_items() as $it ) : ?>
        <li><a href="<?php echo esc_url( $it[1] ); ?>"<?php echo $it[2] ? ' class="is-active" aria-current="page"' : ''; ?>><?php echo esc_html( $it[0] ); ?></a></li>
<?php endforeach; ?>
      </ul>

      <div class="nav-cta">
        <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn">
          Записатись на зустріч
          <span class="arr">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Меню" aria-expanded="false" aria-controls="mobile-nav"><span></span></button>
      </div>
    </nav>
  </div>
</header>

<nav class="mobile-nav" id="mobile-nav" aria-label="Мобільне меню">
<?php foreach ( vrsh_nav_items() as $it ) : ?>
  <a class="m-link<?php echo $it[2] ? ' is-active' : ''; ?>" href="<?php echo esc_url( $it[1] ); ?>"><?php echo esc_html( $it[0] ); ?></a>
<?php endforeach; ?>
  <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn">Записатись на зустріч<span class="arr"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
  <a class="m-phone" href="tel:<?php echo esc_attr( VRSH_PHONE_TEL ); ?>"><?php echo esc_html( VRSH_PHONE ); ?> · Оксана Анатоліївна</a>
  <?php vrsh_lang_switch(); ?>
</nav>

<?php endif; ?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <symbol id="vershyna-logo" viewBox="0 0 200 130">
      <!-- Гора задня -->
      <path d="M82 110 L132 28 L152 58 L168 38 L192 110 Z"/>
      <!-- Гора передня -->
      <path d="M58 110 L100 50 L115 70 L128 56 L142 110 Z" opacity=".78"/>
      <!-- Орел -->
      <path d="M8 92 C 18 80, 34 74, 50 82 C 58 72, 68 66, 82 70 C 76 78, 70 84, 64 90 C 76 90, 86 94, 94 100 L 88 106 C 76 104, 64 104, 52 106 C 60 110, 60 114, 54 116 L 30 116 C 22 112, 14 106, 8 98 Z"/>
      <path d="M8 90 C 4 86, 4 82, 8 78 L 18 82 Z"/>
    </symbol>
  </defs>
</svg>
<main id="main" class="site-main">
