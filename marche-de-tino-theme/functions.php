<?php
/**
 * Le Marché de Tino — functions.php
 * Configuration du thème, menus, scripts, helpers.
 *
 * @package Marche_de_Tino
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =============================================
   1. CONSTANTES DU THEME
   ============================================= */
define( 'MDT_VERSION', '1.0.0' );
define( 'MDT_DIR', get_template_directory() );
define( 'MDT_URI', get_template_directory_uri() );

/* =============================================
   2. SETUP DU THEME
   ============================================= */
function mdt_setup() {
  // Support du titre dynamique
  add_theme_support( 'title-tag' );

  // Images à la une
  add_theme_support( 'post-thumbnails' );

  // Logo personnalisé
  add_theme_support( 'custom-logo', array(
    'height'      => 80,
    'width'       => 80,
    'flex-height' => true,
    'flex-width'  => true,
  ) );

  // HTML5
  add_theme_support( 'html5', array(
    'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
  ) );

  // Menus
  register_nav_menus( array(
    'primary'    => __( 'Menu Principal', 'marche-de-tino' ),
    'footer'     => __( 'Menu Footer', 'marche-de-tino' ),
  ) );

  // Tailles d'images personnalisées
  add_image_size( 'mdt-card', 400, 300, true );
  add_image_size( 'mdt-hero', 1600, 900, true );
  add_image_size( 'mdt-gallery', 600, 500, true );
  add_image_size( 'mdt-news', 600, 400, true );
}
add_action( 'after_setup_theme', 'mdt_setup' );

/* =============================================
   3. ENQUEUE SCRIPTS & STYLES
   ============================================= */
function mdt_enqueue_assets() {
  // Google Fonts
  wp_enqueue_style(
    'mdt-google-fonts',
    'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Work+Sans:wght@300;400;500;600;700&display=swap',
    array(),
    null
  );

  // Tailwind via CDN (dev) — Remplacer par un build local en production
  wp_enqueue_script(
    'mdt-tailwind-cdn',
    'https://cdn.tailwindcss.com',
    array(),
    null,
    false
  );

  // Tailwind config inline
  wp_add_inline_script( 'mdt-tailwind-cdn', mdt_tailwind_config() );

  // Lucide Icons CDN
  wp_enqueue_script(
    'mdt-lucide',
    'https://unpkg.com/lucide@latest/dist/umd/lucide.min.js',
    array(),
    null,
    true
  );
  wp_add_inline_script( 'mdt-lucide', 'lucide.createIcons();' );

  // Custom CSS
  wp_enqueue_style(
    'mdt-custom',
    MDT_URI . '/assets/css/custom.css',
    array(),
    MDT_VERSION
  );

  // Theme stylesheet (mostly for WP declaration)
  wp_enqueue_style(
    'mdt-style',
    get_stylesheet_uri(),
    array( 'mdt-custom' ),
    MDT_VERSION
  );

  // Main JS
  wp_enqueue_script(
    'mdt-main',
    MDT_URI . '/assets/js/main.js',
    array(),
    MDT_VERSION,
    true
  );
}
add_action( 'wp_enqueue_scripts', 'mdt_enqueue_assets' );

/**
 * Tailwind config inline — synchronisé avec le design system
 */
function mdt_tailwind_config() {
  return "
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            heading: ['Playfair Display', 'Georgia', 'serif'],
            body: ['Work Sans', '-apple-system', 'sans-serif'],
          },
          colors: {
            primary: {
              DEFAULT: 'hsl(25, 88%, 50%)',
              foreground: 'hsl(40, 30%, 98%)',
              glow: 'hsl(30, 85%, 62%)',
            },
            secondary: {
              DEFAULT: 'hsl(145, 52%, 32%)',
              foreground: 'hsl(145, 10%, 98%)',
            },
            accent: {
              DEFAULT: 'hsl(25, 15%, 10%)',
              foreground: 'hsl(40, 30%, 95%)',
            },
            muted: {
              DEFAULT: 'hsl(35, 18%, 93%)',
              foreground: 'hsl(25, 10%, 42%)',
            },
            warning: {
              DEFAULT: 'hsl(38, 92%, 50%)',
              foreground: 'hsl(38, 10%, 15%)',
            },
            destructive: {
              DEFAULT: 'hsl(0, 72%, 51%)',
            },
          },
        },
      },
    };
  ";
}

/* =============================================
   4. HELPERS : INFOS BOUTIQUE
   Centralisées ici, facile à modifier.
   ============================================= */
function mdt_store_info( $key = '' ) {
  $info = array(
    'name'       => 'Le Marché de Tino',
    'tagline'    => 'Votre épicerie exotique à Trélazé',
    'address'    => '13, rue Christophe-Colomb',
    'city'       => 'Trélazé',
    'postal'     => '49800',
    'quartier'   => 'Quartier Quantinière',
    'phone'      => '02 41 XX XX XX',
    'email'      => 'contact@marchedetino.fr',
    'whatsapp'   => '+33 6 XX XX XX XX',
    'owner1'     => 'Estelle Gnaly',
    'owner2'     => 'Tino',
    'instagram'  => 'https://instagram.com/marchedetino',
    'tiktok'     => 'https://tiktok.com/@marchedetino',
    'facebook'   => 'https://facebook.com/marchedetino',
    'whatsapp_link' => 'https://wa.me/33600000000',
    'map_embed'  => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2699.8!2d-0.4746!3d47.4417!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDfCsDI2JzMwLjEiTiAwwrAyOCczMC42Ilc!5e0!3m2!1sfr!2sfr!4v1',
  );

  $hours = array(
    array( 'day' => 'Lundi',    'hours' => '9h00 - 19h00' ),
    array( 'day' => 'Mardi',    'hours' => '9h00 - 19h00' ),
    array( 'day' => 'Mercredi', 'hours' => '9h00 - 19h00' ),
    array( 'day' => 'Jeudi',    'hours' => '9h00 - 19h00' ),
    array( 'day' => 'Vendredi', 'hours' => '9h00 - 19h00' ),
    array( 'day' => 'Samedi',   'hours' => '9h00 - 19h00' ),
    array( 'day' => 'Dimanche', 'hours' => 'Fermé' ),
  );
  $info['hours'] = $hours;

  if ( $key && isset( $info[ $key ] ) ) {
    return $info[ $key ];
  }
  return $info;
}

/* =============================================
   5. INCLUDE HELPERS
   ============================================= */
require_once MDT_DIR . '/inc/template-tags.php';
