<?php
/**
 * Le Marché de Tino — functions.php
 *
 * @package Marche_de_Tino
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'MDT_VERSION', '1.0.0' );
define( 'MDT_DIR', get_template_directory() );
define( 'MDT_URI', get_template_directory_uri() );

/* ----- Setup ----- */
function mdt_setup() {
  add_theme_support( 'title-tag' );
  add_theme_support( 'post-thumbnails' );
  add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 80, 'flex-height' => true, 'flex-width' => true ) );
  add_theme_support( 'html5', array( 'search-form','comment-form','comment-list','gallery','caption','style','script' ) );
  register_nav_menus( array( 'primary' => 'Menu Principal', 'footer' => 'Menu Footer' ) );
  add_image_size( 'mdt-card', 400, 300, true );
  add_image_size( 'mdt-hero', 1600, 900, true );
  add_image_size( 'mdt-gallery', 600, 500, true );
}
add_action( 'after_setup_theme', 'mdt_setup' );

/* ----- Enqueue ----- */
function mdt_enqueue() {
  // CSS
  wp_enqueue_style( 'mdt-global',     MDT_URI . '/assets/css/global.css',     array(), MDT_VERSION );
  wp_enqueue_style( 'mdt-components', MDT_URI . '/assets/css/components.css', array('mdt-global'), MDT_VERSION );
  wp_enqueue_style( 'mdt-layout',     MDT_URI . '/assets/css/layout.css',     array('mdt-global'), MDT_VERSION );
  wp_enqueue_style( 'mdt-pages',      MDT_URI . '/assets/css/pages.css',      array('mdt-global'), MDT_VERSION );
  wp_enqueue_style( 'mdt-style',      get_stylesheet_uri(), array('mdt-pages'), MDT_VERSION );

  // Lucide Icons
  wp_enqueue_script( 'mdt-lucide', 'https://unpkg.com/lucide@latest/dist/umd/lucide.min.js', array(), null, true );
  wp_add_inline_script( 'mdt-lucide', 'lucide.createIcons();' );

  // Main JS
  wp_enqueue_script( 'mdt-main', MDT_URI . '/assets/js/main.js', array(), MDT_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'mdt_enqueue' );

/* ----- Store info helper ----- */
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
    'hours' => array(
      array( 'day' => 'Lundi',    'hours' => '9h00 - 19h00' ),
      array( 'day' => 'Mardi',    'hours' => '9h00 - 19h00' ),
      array( 'day' => 'Mercredi', 'hours' => '9h00 - 19h00' ),
      array( 'day' => 'Jeudi',    'hours' => '9h00 - 19h00' ),
      array( 'day' => 'Vendredi', 'hours' => '9h00 - 19h00' ),
      array( 'day' => 'Samedi',   'hours' => '9h00 - 19h00' ),
      array( 'day' => 'Dimanche', 'hours' => 'Fermé' ),
    ),
  );
  if ( $key && isset( $info[ $key ] ) ) return $info[ $key ];
  return $info;
}

require_once MDT_DIR . '/inc/template-tags.php';
