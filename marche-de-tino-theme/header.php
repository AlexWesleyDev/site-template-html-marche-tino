<?php
/**
 * Header — Le Marché de Tino
 * Contient : <!DOCTYPE>, <head>, barre d'info, navbar principale.
 *
 * @package Marche_de_Tino
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$store = mdt_store_info();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo esc_attr( $store['tagline'] ); ?> — Produits africains, antillais, maghrébins et locaux.">
  <?php wp_head(); ?>
</head>
<body <?php body_class( 'font-body bg-[var(--background)] text-[var(--foreground)]' ); ?>>
<?php wp_body_open(); ?>

<!-- ===== Barre d'info supérieure ===== -->
<div class="hidden md:block bg-accent text-accent-foreground" role="banner">
  <div class="max-w-7xl mx-auto px-6 py-2 flex items-center justify-between text-xs font-body">
    <div class="flex items-center gap-4">
      <span class="flex items-center gap-1.5">
        <i data-lucide="map-pin" class="w-3 h-3 text-primary"></i>
        <?php echo esc_html( $store['address'] . ', ' . $store['city'] ); ?>
      </span>
      <span class="flex items-center gap-1.5">
        <i data-lucide="phone" class="w-3 h-3 text-primary"></i>
        <?php echo esc_html( $store['phone'] ); ?>
      </span>
    </div>
    <div class="flex items-center gap-3">
      <span class="text-accent-foreground/60">Lun-Sam : 9h-19h</span>
    </div>
  </div>
</div>

<!-- ===== Navbar principale ===== -->
<nav id="main-navbar" class="navbar sticky top-0 z-50 border-b border-[var(--border)] bg-[var(--background)] transition-shadow duration-300" role="navigation" aria-label="Navigation principale">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-center justify-between h-16 md:h-[4.5rem]">

      <!-- Logo -->
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 group" aria-label="Accueil">
        <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center">
          <span class="text-primary-foreground font-heading text-lg font-bold">T</span>
        </div>
        <div class="flex flex-col">
          <span class="font-heading text-lg font-semibold leading-tight text-[var(--foreground)]">
            Marché de Tino
          </span>
          <span class="text-[10px] font-body text-muted-foreground leading-tight hidden sm:block">
            Épicerie Exotique
          </span>
        </div>
      </a>

      <!-- Desktop Nav -->
      <div class="hidden lg:flex items-center gap-1">
        <?php
        $nav_links = array(
          array( 'url' => home_url( '/' ),            'label' => 'Accueil' ),
          array( 'url' => home_url( '/produits/' ),    'label' => 'Produits' ),
          array( 'url' => home_url( '/a-propos/' ),    'label' => 'À propos' ),
          array( 'url' => home_url( '/galerie/' ),     'label' => 'Galerie' ),
          array( 'url' => home_url( '/actualites/' ),  'label' => 'Actualités' ),
          array( 'url' => home_url( '/recettes/' ),    'label' => 'Recettes' ),
          array( 'url' => home_url( '/contact/' ),     'label' => 'Contact' ),
        );
        // Détecter la page courante
        $current_url = trailingslashit( home_url( $_SERVER['REQUEST_URI'] ) );
        foreach ( $nav_links as $link ) :
          $is_active = ( trailingslashit( $link['url'] ) === $current_url )
                    || ( $link['url'] === home_url( '/' ) && is_front_page() );
          $active_class = $is_active ? 'text-primary bg-primary/[0.08]' : 'text-muted-foreground hover:text-[var(--foreground)] hover:bg-muted';
        ?>
          <a href="<?php echo esc_url( $link['url'] ); ?>"
             class="px-3 py-2 text-sm font-body font-medium rounded-md transition-colors duration-200 <?php echo $active_class; ?>">
            <?php echo esc_html( $link['label'] ); ?>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- CTA + Mobile toggle -->
      <div class="flex items-center gap-3">
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="hidden md:inline-flex">
          <span class="btn btn-primary btn-sm">
            <i data-lucide="phone" class="w-3.5 h-3.5"></i>
            Nous contacter
          </span>
        </a>
        <button id="mobile-menu-toggle" class="lg:hidden p-2 rounded-md hover:bg-muted transition-colors" aria-label="Ouvrir le menu">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
      </div>
    </div>
  </div>
</nav>

<!-- ===== Menu mobile (panneau latéral) ===== -->
<div id="mobile-menu-overlay" class="mobile-menu-overlay"></div>
<aside id="mobile-menu" class="mobile-menu" role="dialog" aria-label="Menu de navigation">
  <div class="flex items-center justify-between mb-6">
    <span class="font-heading text-lg font-semibold">Menu</span>
    <button id="mobile-menu-close" class="p-2 rounded-md hover:bg-muted transition-colors" aria-label="Fermer le menu">
      <i data-lucide="x" class="w-5 h-5"></i>
    </button>
  </div>
  <div class="flex flex-col gap-1">
    <?php foreach ( $nav_links as $link ) :
      $is_active = ( trailingslashit( $link['url'] ) === $current_url );
      $active_class = $is_active ? 'text-primary bg-primary/[0.08]' : 'text-muted-foreground hover:text-[var(--foreground)] hover:bg-muted';
    ?>
      <a href="<?php echo esc_url( $link['url'] ); ?>"
         class="px-4 py-3 text-sm font-body font-medium rounded-lg transition-colors <?php echo $active_class; ?>">
        <?php echo esc_html( $link['label'] ); ?>
      </a>
    <?php endforeach; ?>
    <div class="mt-4 pt-4 border-t border-[var(--border)]">
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary btn-full">
        <i data-lucide="phone" class="w-4 h-4"></i>
        Nous contacter
      </a>
    </div>
  </div>
</aside>

<!-- ===== Début du contenu principal ===== -->
<main id="main-content" role="main">
