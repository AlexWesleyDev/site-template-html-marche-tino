<?php
/**
 * Template Name: Galerie
 * Page galerie photos du Marché de Tino.
 *
 * @package Marche_de_Tino
 */

get_header();
$gallery = mdt_get_gallery();
$gallery_cats = array(
  array( 'id' => 'all',      'label' => 'Toutes' ),
  array( 'id' => 'boutique', 'label' => 'Boutique' ),
  array( 'id' => 'produits', 'label' => 'Produits' ),
  array( 'id' => 'ambiance', 'label' => 'Ambiance' ),
);
?>

<section class="py-12 md:py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="section-header center reveal">
      <h2>Notre Galerie</h2>
      <p>Découvrez l'ambiance chaleureuse du Marché de Tino en images.</p>
      <div class="accent-bar"></div>
    </div>

    <!-- Filtres -->
    <div class="flex flex-wrap justify-center gap-2 mb-10 reveal">
      <?php foreach ( $gallery_cats as $cat ) : ?>
        <button
          type="button"
          class="btn btn-outline btn-sm filter-btn gallery-filter-btn <?php echo $cat['id'] === 'all' ? 'active' : ''; ?>"
          data-category="<?php echo esc_attr( $cat['id'] ); ?>">
          <?php echo esc_html( $cat['label'] ); ?>
        </button>
      <?php endforeach; ?>
    </div>

    <!-- Grille d'images -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-4">
      <?php foreach ( $gallery as $img ) : ?>
        <figure
          class="gallery-item group relative aspect-square rounded-xl overflow-hidden cursor-pointer reveal"
          data-category="<?php echo esc_attr( $img['category'] ); ?>"
          data-full="<?php echo esc_url( $img['src'] ? str_replace( array('w=600','h=500','h=400'), array('w=1200','h=800','h=600'), $img['src'] ) : '' ); ?>">
          <?php mdt_image( $img['src'], $img['alt'], 'w-full h-full object-cover', '600x500' ); ?>
          <div class="gallery-overlay">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/></svg>
          </div>
        </figure>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- Lightbox -->
<div id="lightbox" class="modal-overlay" role="dialog" aria-label="Visionneuse d'images">
  <div class="lightbox-content">
    <button id="lightbox-close" class="modal-close" aria-label="Fermer">&times;</button>
    <img id="lightbox-img" src="" alt="" />
    <button id="lightbox-prev" class="lightbox-nav prev" aria-label="Image précédente">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
    </button>
    <button id="lightbox-next" class="lightbox-nav next" aria-label="Image suivante">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
    </button>
    <p id="lightbox-caption" class="lightbox-caption"></p>
  </div>
</div>

<?php get_footer(); ?>
