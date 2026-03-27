<?php
/**
 * Template Name: Recettes
 * Page affichant les recettes liées aux produits.
 *
 * @package Marche_de_Tino
 */

get_header();
$recipes = mdt_get_recipes();
?>

<section class="py-12 md:py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="section-header center reveal">
      <h2>Nos Recettes</h2>
      <p>Découvrez des recettes traditionnelles à réaliser avec nos produits. De l'Afrique aux Antilles en passant par le Maghreb.</p>
      <div class="accent-bar"></div>
    </div>

    <!-- Grille de recettes -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
      <?php foreach ( $recipes as $i => $recipe ) : ?>
        <article class="card group overflow-hidden reveal cursor-pointer" data-delay="<?php echo ($i % 2) + 1; ?>" data-modal-target="modal-recipe-<?php echo $recipe['id']; ?>">
          <div class="grid grid-cols-1 sm:grid-cols-5">
            <!-- Image -->
            <div class="sm:col-span-2 relative img-zoom aspect-[4/3] sm:aspect-auto">
              <?php mdt_image( $recipe['image'], $recipe['name'], 'w-full h-full object-cover', '400x300' ); ?>
            </div>
            <!-- Contenu -->
            <div class="sm:col-span-3 p-5 flex flex-col">
              <div class="flex items-center gap-2 mb-2 flex-wrap">
                <?php mdt_difficulty_badge( $recipe['difficulty'] ); ?>
                <span class="badge badge-outline">
                  <i data-lucide="clock" class="w-3 h-3 mr-1"></i>
                  <?php echo esc_html( $recipe['duration'] ); ?>
                </span>
              </div>
              <h3 class="font-heading text-base font-semibold text-[var(--foreground)] leading-snug">
                <?php echo esc_html( $recipe['name'] ); ?>
              </h3>
              <p class="mt-1.5 text-sm font-body text-muted-foreground">
                Produit : <span class="text-primary font-medium"><?php echo esc_html( $recipe['product'] ); ?></span>
              </p>
              <p class="mt-2 text-sm font-body text-muted-foreground line-clamp-2">
                <?php echo esc_html( implode( ', ', $recipe['ingredients'] ) ); ?>
              </p>
              <div class="mt-auto pt-3">
                <span class="btn btn-ghost btn-sm">
                  <i data-lucide="chef-hat" class="w-3.5 h-3.5"></i> Voir la recette
                </span>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- Modales de recettes -->
<?php foreach ( $recipes as $recipe ) : ?>
  <div id="modal-recipe-<?php echo $recipe['id']; ?>" class="modal-overlay">
    <div class="modal-content p-0" style="max-height:85vh; overflow-y:auto;">
      <button class="modal-close" aria-label="Fermer">&times;</button>
      <div class="p-6 md:p-8">

        <!-- Header -->
        <div class="flex items-center gap-2 mb-2">
          <?php mdt_difficulty_badge( $recipe['difficulty'] ); ?>
          <span class="badge badge-outline">
            <i data-lucide="clock" class="w-3 h-3 mr-1"></i>
            <?php echo esc_html( $recipe['duration'] ); ?>
          </span>
        </div>
        <h3 class="font-heading text-xl font-semibold text-[var(--foreground)]">
          <?php echo esc_html( $recipe['name'] ); ?>
        </h3>
        <p class="text-sm font-body text-muted-foreground mt-1">
          Recette à base de <?php echo esc_html( $recipe['product'] ); ?>
        </p>

        <!-- Image -->
        <div class="rounded-lg overflow-hidden my-6 aspect-[16/9]">
          <?php mdt_image( $recipe['image'], $recipe['name'], 'w-full h-full object-cover', '800x450' ); ?>
        </div>

        <!-- Ingrédients -->
        <div class="mb-6">
          <h4 class="font-heading text-base font-semibold text-[var(--foreground)] flex items-center gap-2 mb-3">
            <i data-lucide="shopping-basket" class="w-4 h-4 text-primary"></i>
            Ingrédients
          </h4>
          <ul class="space-y-2">
            <?php foreach ( $recipe['ingredients'] as $ing ) : ?>
              <li class="flex items-center gap-2 text-sm font-body text-muted-foreground">
                <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0"></span>
                <?php echo esc_html( $ing ); ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Étapes -->
        <div class="mb-6">
          <h4 class="font-heading text-base font-semibold text-[var(--foreground)] flex items-center gap-2 mb-3">
            <i data-lucide="list-ordered" class="w-4 h-4 text-secondary"></i>
            Préparation
          </h4>
          <ol class="space-y-3">
            <?php foreach ( $recipe['steps'] as $idx => $step ) : ?>
              <li class="flex gap-3 text-sm font-body text-muted-foreground">
                <span class="w-6 h-6 rounded-full bg-primary/[0.1] text-primary text-xs font-semibold flex items-center justify-center shrink-0">
                  <?php echo $idx + 1; ?>
                </span>
                <span class="pt-0.5"><?php echo esc_html( $step ); ?></span>
              </li>
            <?php endforeach; ?>
          </ol>
        </div>

        <!-- Lien vidéo -->
        <a href="<?php echo esc_url( $recipe['video'] ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-warm-outline btn-lg btn-full">
          <i data-lucide="play" class="w-4 h-4"></i>
          Voir la vidéo
          <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
        </a>

      </div>
    </div>
  </div>
<?php endforeach; ?>

<?php get_footer(); ?>
