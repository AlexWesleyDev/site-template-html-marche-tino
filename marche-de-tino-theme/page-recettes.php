<?php
/**
 * Template Name: Recettes
 * @package Marche_de_Tino
 */
get_header();
$recipes = mdt_get_recipes();
?>

<section class="section">
  <div class="container">

    <header class="section-header section-header--center reveal">
      <h2>Nos Recettes</h2>
      <p>Découvrez des recettes traditionnelles à réaliser avec nos produits. De l'Afrique aux Antilles en passant par le Maghreb.</p>
      <div class="accent-bar"></div>
    </header>

    <div class="recipes-grid">
      <?php foreach ($recipes as $i => $r) : ?>
        <article class="card reveal" data-delay="<?php echo ($i%2)+1; ?>" data-modal-target="modal-recipe-<?php echo $r['id']; ?>" style="cursor:pointer">
          <div class="recipe-card__inner">
            <div class="img-zoom" style="position:relative">
              <?php mdt_image($r['image'], $r['name'], 'obj-cover', '400x300'); ?>
            </div>
            <div class="recipe-card__body">
              <div class="recipe-badges">
                <?php mdt_diff_badge($r['difficulty']); ?>
                <span class="badge badge-outline"><i data-lucide="clock" style="width:.75rem;height:.75rem"></i> <?php echo esc_html($r['duration']); ?></span>
              </div>
              <h3 class="font-heading text-base fw-600"><?php echo esc_html($r['name']); ?></h3>
              <p class="text-sm" style="margin-top:.375rem;color:var(--muted-fg)">Produit : <span class="product-card__meta"><?php echo esc_html($r['product']); ?></span></p>
              <p class="text-sm line-clamp-2" style="margin-top:.5rem;color:var(--muted-fg)"><?php echo esc_html(implode(', ',$r['ingredients'])); ?></p>
              <div class="card-footer-push">
                <span class="btn btn-ghost btn-sm"><i data-lucide="chef-hat" style="width:.875rem;height:.875rem"></i> Voir la recette</span>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- Modals -->
<?php foreach ($recipes as $r) : ?>
<div id="modal-recipe-<?php echo $r['id']; ?>" class="modal-overlay">
  <div class="modal-content" style="max-height:85vh;overflow-y:auto">
    <button class="modal-close" aria-label="Fermer">&times;</button>
    <div class="modal-inner">
      <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.5rem">
        <?php mdt_diff_badge($r['difficulty']); ?>
        <span class="badge badge-outline"><i data-lucide="clock" style="width:.75rem;height:.75rem"></i> <?php echo esc_html($r['duration']); ?></span>
      </div>
      <h3 class="font-heading text-xl fw-600"><?php echo esc_html($r['name']); ?></h3>
      <p class="text-sm" style="color:var(--muted-fg);margin-top:.25rem">Recette à base de <?php echo esc_html($r['product']); ?></p>

      <div class="aspect-16-9" style="border-radius:var(--radius);overflow:hidden;margin:1.5rem 0">
        <?php mdt_image($r['image'], $r['name'], 'obj-cover', '800x450'); ?>
      </div>

      <!-- Ingrédients -->
      <h4 class="font-heading text-base fw-600" style="display:flex;align-items:center;gap:.5rem;margin-bottom:.75rem">
        <i data-lucide="shopping-basket" style="width:1rem;height:1rem;color:var(--primary)"></i> Ingrédients
      </h4>
      <ul class="recipe-ingredients">
        <?php foreach ($r['ingredients'] as $ing) : ?>
          <li><span class="recipe-dot"></span> <?php echo esc_html($ing); ?></li>
        <?php endforeach; ?>
      </ul>

      <!-- Étapes -->
      <h4 class="font-heading text-base fw-600" style="display:flex;align-items:center;gap:.5rem;margin:1.5rem 0 .75rem">
        <i data-lucide="list-ordered" style="width:1rem;height:1rem;color:var(--secondary)"></i> Préparation
      </h4>
      <ol class="recipe-steps">
        <?php foreach ($r['steps'] as $idx => $step) : ?>
          <li><span class="recipe-step-num"><?php echo $idx+1; ?></span><span><?php echo esc_html($step); ?></span></li>
        <?php endforeach; ?>
      </ol>

      <!-- Vidéo -->
      <a href="<?php echo esc_url($r['video']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-warm-outline btn-lg btn-full" style="margin-top:1.5rem">
        <i data-lucide="play" style="width:1rem;height:1rem"></i> Voir la vidéo <i data-lucide="external-link" style="width:.875rem;height:.875rem"></i>
      </a>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?php get_footer(); ?>
