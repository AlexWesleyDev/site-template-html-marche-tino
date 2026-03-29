<?php
/**
 * Template Name: Galerie
 * @package Marche_de_Tino
 */
get_header();
$gallery = mdt_get_gallery();
?>

<section class="section">
  <div class="container">

    <header class="section-header section-header--center reveal">
      <h2>Notre Galerie</h2>
      <p>Découvrez l'ambiance chaleureuse du Marché de Tino en images.</p>
      <div class="accent-bar"></div>
    </header>

    <div class="filter-bar reveal">
      <?php
      $gcats = array(array('id'=>'all','label'=>'Toutes'),array('id'=>'boutique','label'=>'Boutique'),array('id'=>'produits','label'=>'Produits'),array('id'=>'ambiance','label'=>'Ambiance'));
      foreach ($gcats as $gc) : ?>
        <button type="button" class="btn btn-outline btn-sm filter-btn gallery-filter-btn <?php echo $gc['id']==='all'?'active':''; ?>" data-category="<?php echo esc_attr($gc['id']); ?>">
          <?php echo esc_html($gc['label']); ?>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="gallery-grid">
      <?php foreach ($gallery as $img) : ?>
        <figure class="gallery-item aspect-square reveal"
                data-category="<?php echo esc_attr($img['category']); ?>"
                data-full="">
          <?php mdt_image($img['src'], $img['alt'], 'obj-cover', '600x500'); ?>
          <div class="gallery-overlay">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/></svg>
          </div>
        </figure>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- Lightbox -->
<div id="lightbox" class="modal-overlay" role="dialog" aria-label="Galerie">
  <div class="lightbox-body">
    <button id="lightbox-close" class="modal-close" aria-label="Fermer">&times;</button>
    <img id="lightbox-img" src="" alt="">
    <button id="lightbox-prev" class="lightbox-nav lightbox-nav--prev" aria-label="Précédent"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg></button>
    <button id="lightbox-next" class="lightbox-nav lightbox-nav--next" aria-label="Suivant"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg></button>
    <p id="lightbox-caption" class="lightbox-caption"></p>
  </div>
</div>

<?php get_footer(); ?>
