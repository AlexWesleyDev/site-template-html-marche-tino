<?php
/**
 * Template Name: À propos
 * Page de présentation du Marché de Tino.
 *
 * @package Marche_de_Tino
 */

get_header();
$store = mdt_store_info();
?>

<div class="py-12 md:py-20">

  <!-- Header -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="section-header center reveal">
      <h2>Notre Histoire</h2>
      <p>Découvrez l'histoire d'Estelle, Tino et de leur épicerie exotique au cœur de Trélazé.</p>
      <div class="accent-bar"></div>
    </div>
  </div>

  <!-- Histoire -->
  <section class="max-w-7xl mx-auto px-4 sm:px-6 mb-16 md:mb-24">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-14 items-center reveal">
      <!-- Image — À REMPLACER par votre photo -->
      <figure class="relative">
        <div class="rounded-2xl overflow-hidden shadow-lg aspect-[4/3]">
          <?php mdt_image( '', 'Le Marché de Tino — boutique', 'w-full h-full object-cover', '700x500' ); ?>
        </div>
        <div class="absolute -bottom-4 -right-4 w-24 h-24 rounded-2xl bg-primary/[0.1] -z-10" aria-hidden="true"></div>
        <div class="absolute -top-4 -left-4 w-16 h-16 rounded-xl bg-secondary/[0.1] -z-10" aria-hidden="true"></div>
      </figure>

      <!-- Texte -->
      <div>
        <h3 class="font-heading text-xl sm:text-2xl font-semibold text-[var(--foreground)] leading-snug">
          Estelle &amp; Tino : une aventure familiale
        </h3>
        <div class="mt-5 space-y-4 text-sm sm:text-base font-body text-muted-foreground leading-relaxed">
          <p>
            Le Marché de Tino est né de la passion d'<strong class="text-[var(--foreground)]"><?php echo esc_html( $store['owner1'] ); ?></strong>
            et de son mari <strong class="text-[var(--foreground)]"><?php echo esc_html( $store['owner2'] ); ?></strong> pour les saveurs du monde.
            Installés dans le <?php echo esc_html( $store['quartier'] ); ?> à <?php echo esc_html( $store['city'] ); ?>,
            au <strong class="text-[var(--foreground)]"><?php echo esc_html( $store['address'] ); ?></strong>,
            ils ont ouvert leur épicerie exotique avec l'ambition d'apporter un nouvel élan au quartier.
          </p>
          <p>
            Après la fermeture de la précédente boutique, Estelle et Tino ont relevé le défi de redonner vie
            à ce commerce de proximité. Leur mission : proposer une variété de produits africains, antillais
            et maghrébins de qualité, tout en valorisant les producteurs locaux de la région d'Anjou.
          </p>
          <p>
            Plus qu'un simple commerce, Le Marché de Tino est un lieu de rencontre et de partage, où chaque
            client est accueilli comme un membre de la famille. Venez découvrir les saveurs du monde, tout
            près de chez vous.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Valeurs -->
  <section class="py-16 md:py-24 bg-muted/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

      <div class="section-header center reveal">
        <h2>Nos Valeurs</h2>
        <p>Ce qui nous anime au quotidien dans notre épicerie.</p>
        <div class="accent-bar"></div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php
        $values = array(
          array( 'icon' => 'heart',      'title' => 'Passion',    'desc' => 'Nous sélectionnons chaque produit avec soin et passion pour vous offrir le meilleur.',                    'color' => 'primary' ),
          array( 'icon' => 'users',      'title' => 'Proximité', 'desc' => 'Nous croyons en une relation de confiance et de proximité avec nos clients.',                             'color' => 'secondary' ),
          array( 'icon' => 'globe',      'title' => 'Diversité', 'desc' => 'Nous célébrons la richesse des cultures africaine, antillaise et maghrébine.',                              'color' => 'warning' ),
          array( 'icon' => 'leaf',       'title' => 'Qualité',   'desc' => 'Des produits authentiques et de qualité, importés ou produits localement.',                                  'color' => 'secondary' ),
          array( 'icon' => 'hand-heart', 'title' => 'Solidarité','desc' => 'Nous soutenons les producteurs locaux et les communautés d\'ici et d\'ailleurs.',                           'color' => 'secondary' ),
          array( 'icon' => 'store',      'title' => 'Dynamisme', 'desc' => 'Apporter un souffle nouveau au quartier Quantinière, c\'est notre mission.',                                'color' => 'primary' ),
        );
        foreach ( $values as $i => $v ) : ?>
          <article class="card reveal" data-delay="<?php echo ($i % 3) + 1; ?>">
            <div class="p-6">
              <div class="w-12 h-12 rounded-xl bg-<?php echo $v['color']; ?>/[0.08] flex items-center justify-center mb-4">
                <i data-lucide="<?php echo esc_attr( $v['icon'] ); ?>" class="w-6 h-6 text-<?php echo $v['color']; ?>"></i>
              </div>
              <h3 class="font-heading text-lg font-semibold text-[var(--foreground)]"><?php echo esc_html( $v['title'] ); ?></h3>
              <p class="mt-2 text-sm font-body text-muted-foreground leading-relaxed"><?php echo esc_html( $v['desc'] ); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

    </div>
  </section>

  <!-- Lieu vivant -->
  <section class="max-w-7xl mx-auto px-4 sm:px-6 py-16 md:py-24">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-14 items-center reveal">
      <div class="order-2 lg:order-1">
        <h3 class="font-heading text-xl sm:text-2xl font-semibold text-[var(--foreground)] leading-snug">
          Un lieu vivant au cœur du quartier
        </h3>
        <div class="mt-5 space-y-4 text-sm sm:text-base font-body text-muted-foreground leading-relaxed">
          <p>
            Le Marché de Tino, c'est bien plus qu'une épicerie. C'est un point de rencontre pour les
            habitants du <?php echo esc_html( $store['quartier'] ); ?>, un endroit où l'on échange des recettes,
            des conseils et des sourires.
          </p>
          <p>
            Estelle et Tino mettent un point d'honneur à connaître leurs clients, à les conseiller sur
            les meilleurs produits et à leur faire découvrir de nouvelles saveurs. Chaque visite au
            Marché de Tino est une invitation au voyage.
          </p>
        </div>
      </div>
      <figure class="order-1 lg:order-2 relative">
        <div class="rounded-2xl overflow-hidden shadow-lg aspect-[4/3]">
          <?php mdt_image( '', 'Ambiance du Marché de Tino', 'w-full h-full object-cover', '700x500' ); ?>
        </div>
        <div class="absolute -bottom-4 -left-4 w-20 h-20 rounded-2xl bg-secondary/[0.1] -z-10" aria-hidden="true"></div>
      </figure>
    </div>
  </section>

</div>

<?php get_footer(); ?>
