<?php
/**
 * 
 * Header.
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<!DOCTYPE html>
<html class="no-js" <?php language_attributes(); ?>>

<head>
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-KTR4M74');</script>
  <!-- End Google Tag Manager -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
  <title><?php wp_title('|', true, 'right'); ?> <?php bloginfo('name'); ?></title>
  <!-- <meta name="description" content=""> -->
  <meta name="author" content="Neivor">
  <meta name="viewport" content="width=device-width">
  <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>" />
  <!-- GA4 user property before Rank Math's gtag config, so page_view carries it -->
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    (function () {
      var tipoVisitante = 'Prospecto';
      try {
        if (window.localStorage.getItem('neivor_cliente_actual')) {
          tipoVisitante = 'Cliente actual';
        }
      } catch (error) {}
      gtag('set', 'user_properties', {tipo_visitante: tipoVisitante});
    })();
  </script>
  <?php wp_head(); ?>
  <!-- Meta Pixel Code -->
  <script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '1142590979472601');
  fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
  src="https://www.facebook.com/tr?id=197329169765507&ev=PageView&noscript=1"
  /></noscript>
  <?php 
    $h_scripts = get_field('heads_scripts');
    if(!empty($h_scripts)){
      foreach ( $h_scripts as $item ) {
          if ( ! empty( $item['scripts'] ) ) {
            echo $item['scripts'] . "\n";
          };
      };
    };
  ?>
</head>

<body <?php body_class(); ?>>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KTR4M74"
  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
<div id="page"> <!-- +Page container -->

  <header id="header-wrapper">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-4 col-md-2">
          <?= get_custom_logo(); ?>
          <div class="close-submenu-movil"></div>
        </div>
        <div class="col-8 col-md-10">
          <div class="bar-menu">
            <span class="top"></span>
            <span class="center"></span>
            <span class="bottom"></span>
          </div>
          <div class="nav-contain">
              <?php get_template_part('partials/globals/nav-menu'); ?>
          </div>
        </div>
        <div class="col-12 d-block d-md-none">
          <div class="nav-menu-movil">
              <?php get_template_part('partials/globals/nav-menu-movil'); ?>
          </div>
        </div>
      </div>
    </div>
  </header>
  <div class="movil-overly-sub-menu d-flex d-md-none align-items-center justify-content-between py-3 px-3">
      <a href="<?= is_page('agenda-una-demo-asesoria') ? '#' : 'https://www.neivor.com/agenda-una-demo-asesoria'; ?>" class="see-demo-link fw-600 p-size-16 px-3" target="_self">
        <span>Ver Demo</span>
      </a>
      <?php $quick_links = get_field('movil_quick_links', 'option'); ?>
      <?php if(!empty($quick_links)): ?>
        <div class="quick-links-wrapper">
          <nav class="quick-links-menu d-none bg-white rounded-16 shadow p-2" id="movil-quick-links" aria-hidden="true">
            <ul class="list-unstyled m-0 py-1">
              <?php foreach($quick_links as $item): ?>
                <li>
                  <a href="<?= $item['link']['url']; ?>" target="<?= $item['link']['target'] ?: '_self'; ?>" class="d-flex align-items-center gap-2 px-3 rounded-12 dark-color fw-600 p-size-16 text-decoration-none">
                    <?= wp_get_attachment_image($item['icon']['ID'] ?? '', 'large', false, array(
                      'class' => 'quick-link-icon',
                      'loading' => 'lazy',
                      'decoding' => 'async'
                    )); ?>
                    <span><?= $item['link']['title']; ?></span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </nav>
          <button class="quick-links-toggle rounded-50" type="button" aria-controls="movil-quick-links" aria-expanded="false" aria-label="Más opciones">
            <span></span>
            <span></span>
            <span></span>
          </button>
        </div>
      <?php endif; ?>
  </div>