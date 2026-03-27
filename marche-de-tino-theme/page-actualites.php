<?php
/**
 * Template Name: Actualités
 * Page listant les actualités et promotions.
 *
 * @package Marche_de_Tino
 */

get_header();
$news = mdt_get_news();

// Tri par date décroissante
usort( $news, function( $a, $b ) {
  return strtotime( $b['date'] ) - strtotime( $a['date'] );
});

$tag_classes = array(
  'Arrivage'   => 'badge-primary',
  'Promotion'  => 'badge-secondary',
  'Événement'  => 'badge-moyen',
  'Nouveau'    => 'badge-cat-africain',
  'Local'      => 'badge-outline',
);
?>

<section class="py-12 md:py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="section-header center reveal">
      <h2>Actualités &amp; Promotions</h2>
      <p>Restez informé de nos dernières nouveautés, arrivages et événements.</p>
      <div class="accent-bar"></div>
    </div>

    <?php if ( ! empty( $news ) ) : $featured = $news[0]; ?>
    <!-- Article mis en avant -->
    <article class="card overflow-hidden mb-12 reveal cursor-pointer" data-modal-target="modal-news-<?php echo $featured['id']; ?>">
      <div class="grid grid-cols-1 lg:grid-cols-2">
        <div class="relative img-zoom aspect-[16/10] lg:aspect-auto">
          <?php mdt_image( $featured['image'], $featured['title'], 'w-full h-full object-cover', '600x400' ); ?>
          <div class="absolute top-4 left-4">
            <span class="badge <?php echo isset( $tag_classes[ $featured['tag'] ] ) ? $tag_classes[ $featured['tag'] ] : 'badge-primary'; ?>">
              <?php echo esc_html( $featured['tag'] ); ?>
            </span>
          </div>
        </div>
        <div class="p-6 lg:p-10 flex flex-col justify-center">
          <div class="flex items-center gap-2 mb-3">
            <i data-lucide="calendar" class="w-4 h-4 text-muted-foreground"></i>
            <time class="text-sm font-body text-muted-foreground" datetime="<?php echo esc_attr( $featured['date'] ); ?>">
              <?php echo date_i18n( 'j F Y', strtotime( $featured['date'] ) ); ?>
            </time>
          </div>
          <h3 class="font-heading text-xl sm:text-2xl font-semibold text-[var(--foreground)] leading-snug">
            <?php echo esc_html( $featured['title'] ); ?>
          </h3>
          <p class="mt-3 text-sm sm:text-base font-body text-muted-foreground leading-relaxed">
            <?php echo esc_html( $featured['excerpt'] ); ?>
          </p>
          <div class="mt-5">
            <span class="btn btn-outline btn-sm gap-1">Lire l'article <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i></span>
          </div>
        </div>
      </div>
    </article>
    <?php endif; ?>

    <!-- Autres articles -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ( array_slice( $news, 1 ) as $i => $article ) : ?>
        <article class="card group flex flex-col h-full reveal cursor-pointer" data-delay="<?php echo $i + 1; ?>" data-modal-target="modal-news-<?php echo $article['id']; ?>">
          <div class="relative img-zoom aspect-[16/10]">
            <?php mdt_image( $article['image'], $article['title'], 'w-full h-full object-cover', '600x400' ); ?>
            <div class="absolute top-3 left-3">
              <span class="badge <?php echo isset( $tag_classes[ $article['tag'] ] ) ? $tag_classes[ $article['tag'] ] : 'badge-primary'; ?>">
                <?php echo esc_html( $article['tag'] ); ?>
              </span>
            </div>
          </div>
          <div class="p-5 flex flex-col flex-1">
            <div class="flex items-center gap-2 mb-2">
              <i data-lucide="calendar" class="w-3.5 h-3.5 text-muted-foreground"></i>
              <time class="text-xs font-body text-muted-foreground" datetime="<?php echo esc_attr( $article['date'] ); ?>">
                <?php echo date_i18n( 'j F Y', strtotime( $article['date'] ) ); ?>
              </time>
            </div>
            <h3 class="font-heading text-base font-semibold text-[var(--foreground)] leading-snug">
              <?php echo esc_html( $article['title'] ); ?>
            </h3>
            <p class="mt-2 text-sm font-body text-muted-foreground leading-relaxed line-clamp-2">
              <?php echo esc_html( $article['excerpt'] ); ?>
            </p>
            <div class="mt-auto pt-3">
              <span class="inline-flex items-center gap-1 text-sm font-body font-medium text-primary">
                Lire la suite <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
              </span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- Modales d'articles -->
<?php foreach ( $news as $article ) : ?>
  <div id="modal-news-<?php echo $article['id']; ?>" class="modal-overlay">
    <div class="modal-content p-0">
      <button class="modal-close" aria-label="Fermer">&times;</button>
      <div class="p-6 md:p-8">
        <div class="flex items-center gap-2 mb-2">
          <span class="badge <?php echo isset( $tag_classes[ $article['tag'] ] ) ? $tag_classes[ $article['tag'] ] : 'badge-primary'; ?>">
            <?php echo esc_html( $article['tag'] ); ?>
          </span>
          <time class="text-xs font-body text-muted-foreground" datetime="<?php echo esc_attr( $article['date'] ); ?>">
            <?php echo date_i18n( 'j F Y', strtotime( $article['date'] ) ); ?>
          </time>
        </div>
        <h3 class="font-heading text-xl font-semibold text-[var(--foreground)] mb-4">
          <?php echo esc_html( $article['title'] ); ?>
        </h3>
        <div class="rounded-lg overflow-hidden mb-4 aspect-[16/9]">
          <?php mdt_image( $article['image'], $article['title'], 'w-full h-full object-cover', '600x340' ); ?>
        </div>
        <p class="text-sm sm:text-base font-body text-[var(--foreground)] leading-relaxed">
          <?php echo esc_html( $article['content'] ); ?>
        </p>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<?php get_footer(); ?>
