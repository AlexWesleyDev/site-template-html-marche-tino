<?php
/**
 * Header — Le Marché de Tino
 * @package Marche_de_Tino
 */
if ( ! defined( 'ABSPATH' ) ) exit;
$store = mdt_store_info();
$nav_links = array(
  array('url' => home_url('/'),           'label' => 'Accueil',     'slug' => 'accueil'),
  array('url' => home_url('/produits/'),   'label' => 'Produits',    'slug' => 'produits'),
  array('url' => home_url('/a-propos/'),   'label' => 'À propos',    'slug' => 'a-propos'),
  array('url' => home_url('/galerie/'),    'label' => 'Galerie',     'slug' => 'galerie'),
  array('url' => home_url('/actualites/'), 'label' => 'Actualités',  'slug' => 'actualites'),
  array('url' => home_url('/recettes/'),   'label' => 'Recettes',    'slug' => 'recettes'),
  array('url' => home_url('/contact/'),    'label' => 'Contact',     'slug' => 'contact'),
);
$current = trailingslashit( home_url( $_SERVER['REQUEST_URI'] ) );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo esc_attr($store['tagline']); ?> — Produits africains, antillais, maghrébins et locaux.">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Barre d'info -->
<div class="top-bar" role="banner">
  <div class="top-bar__inner">
    <div class="top-bar__left">
      <span class="top-bar__item"><i data-lucide="map-pin" style="width:.75rem;height:.75rem"></i> <?php echo esc_html($store['address'].', '.$store['city']); ?></span>
      <span class="top-bar__item"><i data-lucide="phone" style="width:.75rem;height:.75rem"></i> <?php echo esc_html($store['phone']); ?></span>
    </div>
    <div class="top-bar__right">Lun-Sam : 9h-19h</div>
  </div>
</div>

<!-- Navbar -->
<nav id="main-navbar" class="navbar" role="navigation" aria-label="Navigation principale">
  <div class="navbar__inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" aria-label="Accueil">
      <div class="logo__icon"><span>T</span></div>
      <div class="logo__text">
        <span class="logo__name">Marché de Tino</span>
        <span class="logo__sub">Épicerie Exotique</span>
      </div>
    </a>
    <div class="nav-links">
      <?php foreach ($nav_links as $l) :
        $is_active = (trailingslashit($l['url']) === $current) || ($l['slug']==='accueil' && is_front_page());
      ?>
        <a href="<?php echo esc_url($l['url']); ?>" <?php if($is_active) echo 'class="active"'; ?>><?php echo esc_html($l['label']); ?></a>
      <?php endforeach; ?>
    </div>
    <div class="nav-right">
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-primary btn-sm nav-cta">
        <i data-lucide="phone" style="width:.875rem;height:.875rem"></i> Nous contacter
      </a>
      <button id="mobile-menu-toggle" class="menu-toggle" aria-label="Ouvrir le menu">
        <i data-lucide="menu" style="width:1.25rem;height:1.25rem"></i>
      </button>
    </div>
  </div>
</nav>

<!-- Menu mobile -->
<div id="mobile-overlay" class="mobile-overlay"></div>
<aside id="mobile-drawer" class="mobile-drawer" role="dialog" aria-label="Menu">
  <div class="mobile-drawer__head">
    <h3>Menu</h3>
    <button id="mobile-close" class="mobile-drawer__close" aria-label="Fermer">
      <i data-lucide="x" style="width:1.25rem;height:1.25rem"></i>
    </button>
  </div>
  <div class="mobile-drawer__links">
    <?php foreach ($nav_links as $l) :
      $is_active = (trailingslashit($l['url']) === $current);
    ?>
      <a href="<?php echo esc_url($l['url']); ?>" <?php if($is_active) echo 'class="active"'; ?>><?php echo esc_html($l['label']); ?></a>
    <?php endforeach; ?>
    <div class="mobile-drawer__cta">
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-primary btn-full">
        <i data-lucide="phone" style="width:1rem;height:1rem"></i> Nous contacter
      </a>
    </div>
  </div>
</aside>

<main id="main-content" role="main">
