<?php
/**
 * Template Name: Page d'accueil
 * Template: front-page.php
 * Page d'accueil du Marché de Tino.
 *
 * @package Marche_de_Tino
 */

get_header();
$store    = mdt_store_info();
$products = mdt_get_products();
$news     = mdt_get_news();

// Trier les actualités par date décroissante
usort( $news, function( $a, $b ) {
  return strtotime( $b['date'] ) - strtotime( $a['date'] );
});
$featured_products = array_slice( $products, 0, 6 );
$latest_news       = array_slice( $news, 0, 3 );
?>

<!-- ============================================
     HERO SECTION
     ============================================ -->
<section class="relative min-h-[85vh] md:min-h-[90vh] flex items-center overflow-hidden">
  <!-- Image de fond — À REMPLACER par votre photo de boutique -->
  <div class="absolute inset-0">
    <?php mdt_image( '', 'Le Marché de Tino — Boutique', 'w-full h-full object-cover', '1600x900' ); ?>
    <div class="absolute inset-0" style="background: linear-gradient(135deg, hsla(25,20%,10%,0.85), hsla(25,15%,8%,0.7));"></div>
    <div class="absolute inset-0 bg-accent/50"></div>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 py-20 md:py-28 w-full">
    <div class="max-w-2xl reveal">

      <span class="badge badge-outline mb-6 bg-primary/20 text-accent-foreground border-accent-foreground/20">
        <i data-lucide="map-pin" class="w-3 h-3 mr-1"></i>
        <?php echo esc_html( $store['quartier'] . ', ' . $store['city'] ); ?>
      </span>

      <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight text-accent-foreground">
        Bienvenue au <span class="text-primary">Marché de Tino</span>
      </h1>

      <p class="mt-5 text-base md:text-lg font-body text-accent-foreground/80 leading-relaxed max-w-xl">
        Votre épicerie exotique à Trélazé. Découvrez une grande variété de produits
        africains, antillais et maghrébins, ainsi que des produits locaux d'Anjou.
      </p>

      <div class="mt-8 flex flex-wrap gap-3">
        <a href="<?php echo esc_url( home_url( '/produits/' ) ); ?>" class="btn btn-primary btn-lg">
          Découvrir nos produits
          <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-hero btn-lg">
          <i data-lucide="phone" class="w-4 h-4"></i>
          Nous contacter
        </a>
      </div>

      <div class="mt-10 flex flex-wrap gap-4 text-accent-foreground/70">
        <span class="flex items-center gap-2 text-sm font-body">
          <i data-lucide="clock" class="w-4 h-4 text-primary"></i> Lun-Sam : 9h-19h
        </span>
        <span class="flex items-center gap-2 text-sm font-body">
          <i data-lucide="map-pin" class="w-4 h-4 text-primary"></i>
          <?php echo esc_html( $store['address'] ); ?>
        </span>
      </div>

    </div>
  </div>
</section>

<!-- ============================================
     PRESENTATION SECTION
     ============================================ -->
<section class="py-16 md:py-24 bg-[var(--background)]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="section-header center reveal">
      <h2>Un monde de saveurs à votre porte</h2>
      <p>Le Marché de Tino vous propose le meilleur de l'Afrique, des Antilles et du Maghreb, avec une touche locale pour satisfaire toutes les envies.</p>
      <div class="accent-bar"></div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <?php
      $categories_info = array(
        array( 'icon' => 'globe',    'title' => 'Produits Africains',   'desc' => 'Manioc, banane plantain, épices, sauces et bien plus encore.',           'color' => 'primary' ),
        array( 'icon' => 'leaf',     'title' => 'Produits Antillais',   'desc' => 'Fruits tropicaux, piments, épices créoles et spécialités.',              'color' => 'secondary' ),
        array( 'icon' => 'star',     'title' => 'Produits Maghrébins',  'desc' => 'Couscous, dattes, olives, épices et pâtisseries orientales.',            'color' => 'warning' ),
        array( 'icon' => 'heart',    'title' => 'Produits Locaux',      'desc' => 'Miel d\'Anjou, savons artisanaux, biscuits régionaux.',                   'color' => 'secondary' ),
      );
      foreach ( $categories_info as $i => $cat ) : ?>
        <article class="card reveal" data-delay="<?php echo $i + 1; ?>">
          <div class="p-6">
            <div class="w-12 h-12 rounded-xl bg-<?php echo $cat['color']; ?>/[0.08] flex items-center justify-center mb-4">
              <i data-lucide="<?php echo esc_attr( $cat['icon'] ); ?>" class="w-6 h-6 text-<?php echo $cat['color']; ?>"></i>
            </div>
            <h3 class="font-heading text-lg font-semibold text-[var(--foreground)]"><?php echo esc_html( $cat['title'] ); ?></h3>
            <p class="mt-2 text-sm font-body text-muted-foreground leading-relaxed"><?php echo esc_html( $cat['desc'] ); ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ============================================
     PRODUITS PHARES
     ============================================ -->
<section class="py-16 md:py-24 bg-muted/50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-10 md:mb-14 gap-4 reveal">
      <div>
        <h2 class="font-heading text-2xl sm:text-3xl lg:text-4xl font-semibold text-[var(--foreground)] leading-tight">Nos produits phares</h2>
        <p class="mt-3 text-base md:text-lg font-body text-muted-foreground">Découvrez notre sélection de produits populaires</p>
        <div class="mt-4 w-16 h-1 rounded-full bg-primary"></div>
      </div>
      <a href="<?php echo esc_url( home_url( '/produits/' ) ); ?>" class="btn btn-outline gap-2">
        Voir tous les produits <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ( $featured_products as $i => $p ) : ?>
        <article class="card group flex flex-col h-full reveal" data-delay="<?php echo ($i % 3) + 1; ?>">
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
            <h3 class="font-heading text-base font-semibold text-[var(--foreground)] leading-snug"><?php echo esc_html( $p['name'] ); ?></h3>
            <p class="mt-1.5 text-sm font-body text-muted-foreground leading-relaxed line-clamp-2"><?php echo esc_html( $p['description'] ); ?></p>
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

<!-- ============================================
     ACTUALITÉS / PROMOTIONS
     ============================================ -->
<section class="py-16 md:py-24 bg-[var(--background)]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-10 md:mb-14 gap-4 reveal">
      <div>
        <h2 class="font-heading text-2xl sm:text-3xl lg:text-4xl font-semibold text-[var(--foreground)] leading-tight">Actualités &amp; Promotions</h2>
        <p class="mt-3 text-base md:text-lg font-body text-muted-foreground">Restez informé de nos dernières nouveautés</p>
        <div class="mt-4 w-16 h-1 rounded-full bg-primary"></div>
      </div>
      <a href="<?php echo esc_url( home_url( '/actualites/' ) ); ?>" class="btn btn-outline gap-2">
        Toutes les actualités <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
      <?php foreach ( $latest_news as $i => $article ) : ?>
        <article class="card group flex flex-col h-full reveal" data-delay="<?php echo $i + 1; ?>">
          <div class="relative img-zoom aspect-[16/10]">
            <?php mdt_image( $article['image'], $article['title'], 'w-full h-full object-cover', '600x400' ); ?>
            <div class="absolute top-3 left-3">
              <span class="badge badge-primary"><?php echo esc_html( $article['tag'] ); ?></span>
            </div>
          </div>
          <div class="p-5 flex flex-col flex-1">
            <time class="text-xs font-body text-muted-foreground" datetime="<?php echo esc_attr( $article['date'] ); ?>">
              <?php echo date_i18n( 'j F Y', strtotime( $article['date'] ) ); ?>
            </time>
            <h3 class="mt-2 font-heading text-base font-semibold text-[var(--foreground)] leading-snug">
              <?php echo esc_html( $article['title'] ); ?>
            </h3>
            <p class="mt-2 text-sm font-body text-muted-foreground leading-relaxed line-clamp-2">
              <?php echo esc_html( $article['excerpt'] ); ?>
            </p>
            <div class="mt-auto pt-3">
              <a href="<?php echo esc_url( home_url( '/actualites/' ) ); ?>" class="inline-flex items-center gap-1 text-sm font-body font-medium text-primary hover:text-primary/80 transition-colors">
                Lire la suite <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ============================================
     RÉSEAUX SOCIAUX CTA
     ============================================ -->
<section class="py-16 md:py-24 bg-muted/50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="reveal rounded-2xl bg-accent text-accent-foreground overflow-hidden relative">
      <div class="relative p-8 md:p-14 lg:p-16">
        <div class="max-w-2xl">
          <h2 class="font-heading text-2xl sm:text-3xl lg:text-4xl font-semibold leading-tight text-accent-foreground">
            Suivez-nous sur les réseaux sociaux
          </h2>
          <p class="mt-4 text-base font-body text-accent-foreground/70 leading-relaxed">
            Restez connecté avec Le Marché de Tino. Retrouvez nos arrivages, promotions et recettes.
          </p>
          <div class="mt-8 flex flex-wrap gap-3">
            <a href="<?php echo esc_url( $store['instagram'] ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-hero btn-lg">
              <i data-lucide="instagram" class="w-5 h-5"></i> Instagram
            </a>
            <a href="<?php echo esc_url( $store['facebook'] ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-hero btn-lg">
              <i data-lucide="facebook" class="w-5 h-5"></i> Facebook
            </a>
            <a href="<?php echo esc_url( $store['whatsapp_link'] ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-hero btn-lg">
              <i data-lucide="phone" class="w-5 h-5"></i> WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================
     PLAN D'ACCÈS
     ============================================ -->
<section class="py-16 md:py-24 bg-[var(--background)]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="section-header center reveal">
      <h2>Venez nous rendre visite</h2>
      <p>Nous sommes situés au cœur du quartier Quantinière à Trélazé.</p>
      <div class="accent-bar"></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 reveal">
      <!-- Infos -->
      <div class="lg:col-span-2 space-y-5">
        <div class="card">
          <div class="p-6 space-y-5">
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 rounded-lg bg-primary/[0.1] flex items-center justify-center shrink-0">
                <i data-lucide="map-pin" class="w-5 h-5 text-primary"></i>
              </div>
              <div>
                <h4 class="font-heading text-sm font-semibold text-[var(--foreground)]">Adresse</h4>
                <p class="text-sm font-body text-muted-foreground mt-0.5">
                  <?php echo esc_html( $store['address'] ); ?><br>
                  <?php echo esc_html( $store['postal'] . ' ' . $store['city'] ); ?>
                </p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 rounded-lg bg-primary/[0.1] flex items-center justify-center shrink-0">
                <i data-lucide="phone" class="w-5 h-5 text-primary"></i>
              </div>
              <div>
                <h4 class="font-heading text-sm font-semibold text-[var(--foreground)]">Téléphone</h4>
                <p class="text-sm font-body text-muted-foreground mt-0.5"><?php echo esc_html( $store['phone'] ); ?></p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 rounded-lg bg-secondary/[0.1] flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-5 h-5 text-secondary"></i>
              </div>
              <div>
                <h4 class="font-heading text-sm font-semibold text-[var(--foreground)]">Horaires</h4>
                <p class="text-sm font-body text-muted-foreground mt-0.5">
                  Lundi - Samedi : 9h00 - 19h00<br>Dimanche : Fermé
                </p>
              </div>
            </div>
          </div>
        </div>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary btn-lg btn-full mt-2">
          <i data-lucide="shopping-bag" class="w-4 h-4"></i> Planifier votre visite
        </a>
      </div>

      <!-- Carte -->
      <div class="lg:col-span-3">
        <div class="card overflow-hidden h-full">
          <iframe
            title="Le Marché de Tino - Google Maps"
            src="<?php echo esc_url( $store['map_embed'] ); ?>"
            width="100%" height="100%"
            style="border:0; min-height:350px;"
            allowfullscreen loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>
    </div>

  </div>
</section>

<?php get_footer(); ?>
