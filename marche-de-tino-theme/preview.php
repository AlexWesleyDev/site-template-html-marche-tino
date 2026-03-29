<?php
/**
 * Preview standalone — Simule l'environnement WordPress
 * @package Marche_de_Tino
 */

// Simuler ABSPATH
define('ABSPATH', true);

// Simuler les fonctions WordPress basiques
function home_url($path = '') {
  return 'http://localhost:8088' . $path;
}

function get_template_directory() {
  return __DIR__;
}

function get_template_directory_uri() {
  return 'http://localhost:8088';
}

function get_stylesheet_uri() {
  return 'http://localhost:8088/style.css';
}

function language_attributes() {
  echo 'lang="fr-FR"';
}

function bloginfo($show = '') {
  if ($show === 'charset') echo 'UTF-8';
  if ($show === 'name') echo 'Le Marché de Tino';
}

function wp_head() {
  // CSS
  echo '<link rel="stylesheet" href="http://localhost:8088/assets/css/global.css">' . "\n";
  echo '<link rel="stylesheet" href="http://localhost:8088/assets/css/components.css">' . "\n";
  echo '<link rel="stylesheet" href="http://localhost:8088/assets/css/layout.css">' . "\n";
  echo '<link rel="stylesheet" href="http://localhost:8088/assets/css/pages.css">' . "\n";
  echo '<link rel="stylesheet" href="http://localhost:8088/style.css">' . "\n";
  // Lucide Icons
  echo '<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>' . "\n";
}

function wp_footer() {
  // Main JS
  echo '<script src="http://localhost:8088/assets/js/main.js"></script>' . "\n";
  echo '<script>if(typeof lucide !== "undefined") lucide.createIcons();</script>' . "\n";
}

function wp_body_open() {}

function body_class() {
  echo 'class="page-home"';
}

function is_front_page() {
  return true;
}

function esc_url($url) {
  return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
}

function esc_html($text) {
  return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function esc_attr($text) {
  return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function date_i18n($format, $timestamp) {
  return date($format, $timestamp);
}

function get_header() {
  require __DIR__ . '/header.php';
}

function get_footer() {
  require __DIR__ . '/footer.php';
}

function trailingslashit($string) {
  return rtrim($string, '/\\') . '/';
}

// Inclure les fonctions du thème
define('MDT_VERSION', '1.0.0');
define('MDT_DIR', __DIR__);
define('MDT_URI', 'http://localhost:8088');

require_once __DIR__ . '/inc/template-tags.php';

function mdt_store_info($key = '') {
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
      array('day' => 'Lundi',    'hours' => '9h00 - 19h00'),
      array('day' => 'Mardi',    'hours' => '9h00 - 19h00'),
      array('day' => 'Mercredi', 'hours' => '9h00 - 19h00'),
      array('day' => 'Jeudi',    'hours' => '9h00 - 19h00'),
      array('day' => 'Vendredi', 'hours' => '9h00 - 19h00'),
      array('day' => 'Samedi',   'hours' => '9h00 - 19h00'),
      array('day' => 'Dimanche', 'hours' => 'Fermé'),
    ),
  );
  if ($key && isset($info[$key])) return $info[$key];
  return $info;
}

// Obtenir le paramètre page
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Router simple
switch ($page) {
  case 'produits':
    require __DIR__ . '/page-produits.php';
    break;
  case 'a-propos':
    require __DIR__ . '/page-a-propos.php';
    break;
  case 'galerie':
    require __DIR__ . '/page-galerie.php';
    break;
  case 'actualites':
    require __DIR__ . '/page-actualites.php';
    break;
  case 'recettes':
    require __DIR__ . '/page-recettes.php';
    break;
  case 'contact':
    require __DIR__ . '/page-contact.php';
    break;
  default:
    require __DIR__ . '/front-page.php';
    break;
}
