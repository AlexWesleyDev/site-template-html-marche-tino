<?php
/**
 * Template Name: Produits
 * Page affichant tous les produits avec filtres.
 *
 * @package Marche_de_Tino
 */

get_header();
$products   = mdt_get_products();
$categories = array(
  array( 'id' => 'all',       'label' => 'Tous' ),
  array( 'id' => 'africain',  'label' => 'Africains' ),
  array( 'id' => 'antillais', 'label' => 'Antillais' ),
  array( 'id' => 'maghrebin', 'label' => 'Maghrébins' ),
  array( 'id' => 'local',     'label' => 'Locaux' ),
  array( 'id' => 'vetement',  'label' => 'Vêtements' ),
);
?>

<section class="py-12 md:py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="section-header center reveal">
      <h2>Nos Produits</h2>
      <p>Explorez notre large gamme de produits africains, antillais, maghrébins et locaux.</p>
      <div class="accent-bar"></div>
    </div>

    <!-- Filtres -->
    <div class="mb-10 space-y-5 reveal">
      <!-- Barre de recherche -->
      <div class="max-w-md mx-auto relative">
        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground pointer-events-none"></i>
        <input
          type="text"
          id="product-search"
          placeholder="Rechercher un produit..."
          class="form-input pl-10 pr-10 h-11"
        />
        <button id="product-search-clear" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-[var(--foreground)] transition-colors" style="display:none;" aria-label="Effacer la recherche">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <!-- Boutons catégories -->
      <div class="flex flex-wrap justify-center gap-2">
        <?php foreach ( $categories as $cat ) : ?>
          <button
            type="button"
            class="btn btn-outline btn-sm filter-btn <?php echo $cat['id'] === 'all' ? 'active' : ''; ?>"
            data-category="<?php echo esc_attr( $cat['id'] ); ?>">
            <?php echo esc_html( $cat['label'] ); ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Compteur -->
    <p id="product-count" class="text-sm font-body text-muted-foreground mb-6">
      <?php echo count( $products ); ?> produits trouvés
    </p>

    <!-- Grille produits -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
      <?php foreach ( $products as $p ) : ?>
        <article
          class="card group product-card flex flex-col h-full reveal"
          data-category="<?php echo esc_attr( $p['category'] ); ?>"
          data-name="<?php echo esc_attr( $p['name'] ); ?>"
          data-description="<?php echo esc_attr( $p['description'] ); ?>">
          <!-- Image -->
          <div class="relative img-zoom aspect-[4/3]">
            <?php mdt_image( $p['image'], $p['name'], 'w-full h-full object-cover', '400x300' ); ?>
            <div class="absolute top-3 left-3 flex items-center gap-2">
              <?php mdt_category_badge( $p['category'] ); ?>
              <?php if ( $p['isNew'] ) : ?>
                <span class="badge badge-secondary">
                  <i data-lucide="sparkles" class="w-3 h-3 mr-1"></i> Nouveau
                </span>
              <?php endif; ?>
            </div>
          </div>
          <!-- Contenu -->
          <div class="p-4 flex flex-col flex-1">
            <h3 class="font-heading text-base font-semibold text-[var(--foreground)] leading-snug">
              <?php echo esc_html( $p['name'] ); ?>
            </h3>
            <p class="mt-1.5 text-sm font-body text-muted-foreground leading-relaxed line-clamp-2">
              <?php echo esc_html( $p['description'] ); ?>
            </p>
            <?php if ( $p['hasRecipe'] ) : ?>
              <div class="mt-auto pt-3">
                <a href="<?php echo esc_url( home_url( '/recettes/' ) ); ?>" class="btn btn-ghost btn-sm">
                  <i data-lucide="book-open" class="w-3.5 h-3.5"></i> Voir la recette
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
