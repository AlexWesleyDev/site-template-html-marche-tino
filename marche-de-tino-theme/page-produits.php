<?php
/**
 * Template Name: Produits
 * @package Marche_de_Tino
 */
get_header();
$products = mdt_get_products();
$categories = array(
  array('id'=>'all','label'=>'Tous'),
  array('id'=>'africain','label'=>'Africains'),
  array('id'=>'antillais','label'=>'Antillais'),
  array('id'=>'maghrebin','label'=>'Maghrébins'),
  array('id'=>'local','label'=>'Locaux'),
  array('id'=>'vetement','label'=>'Vêtements'),
);
?>

<section class="section">
  <div class="container">

    <header class="section-header section-header--center reveal">
      <h2>Nos Produits</h2>
      <p>Explorez notre large gamme de produits africains, antillais, maghrébins et locaux.</p>
      <div class="accent-bar"></div>
    </header>

    <!-- Filtres -->
    <div class="reveal">
      <div class="search-wrap">
        <i data-lucide="search" class="search-icon" style="width:1rem;height:1rem"></i>
        <input type="text" id="product-search" placeholder="Rechercher un produit..." class="form-input form-input--search">
        <button id="product-search-clear" class="search-clear" aria-label="Effacer"><i data-lucide="x" style="width:1rem;height:1rem"></i></button>
      </div>
      <div class="filter-bar">
        <?php foreach ($categories as $cat) : ?>
          <button type="button" class="btn btn-outline btn-sm filter-btn <?php echo $cat['id']==='all'?'active':''; ?>" data-category="<?php echo esc_attr($cat['id']); ?>">
            <?php echo esc_html($cat['label']); ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <p id="product-count" class="result-count"><?php echo count($products); ?> produits trouvés</p>

    <!-- Grille -->
    <div class="products-grid">
      <?php foreach ($products as $p) : ?>
        <article class="card card-flex product-card reveal"
                 data-category="<?php echo esc_attr($p['category']); ?>"
                 data-name="<?php echo esc_attr($p['name']); ?>"
                 data-description="<?php echo esc_attr($p['description']); ?>">
          <div class="img-zoom aspect-4-3" style="position:relative">
            <?php mdt_image($p['image'], $p['name'], 'obj-cover', '400x300'); ?>
            <div class="product-card__badges">
              <?php mdt_cat_badge($p['category']); ?>
              <?php if ($p['isNew']) : ?>
                <span class="badge badge-secondary"><i data-lucide="sparkles" style="width:.75rem;height:.75rem"></i> Nouveau</span>
              <?php endif; ?>
            </div>
          </div>
          <div class="card-body">
            <h3 class="font-heading text-base fw-600"><?php echo esc_html($p['name']); ?></h3>
            <p class="text-sm line-clamp-2" style="margin-top:.375rem;color:var(--muted-fg);line-height:1.625"><?php echo esc_html($p['description']); ?></p>
            <?php if ($p['hasRecipe']) : ?>
              <div class="card-footer-push">
                <a href="<?php echo esc_url(home_url('/recettes/')); ?>" class="btn btn-ghost btn-sm">
                  <i data-lucide="book-open" style="width:.875rem;height:.875rem"></i> Voir la recette
                </a>
              </div>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<?php get_footer(); ?>
