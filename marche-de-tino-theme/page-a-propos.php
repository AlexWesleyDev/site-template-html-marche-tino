<?php
/**
 * Template Name: À propos
 * @package Marche_de_Tino
 */
get_header();
$store = mdt_store_info();
?>

<div>

  <!-- Header -->
  <section class="section" style="padding-bottom:0">
    <div class="container">
      <header class="section-header section-header--center reveal">
        <h2>Notre Histoire</h2>
        <p>Découvrez l'histoire d'Estelle, Tino et de leur épicerie exotique au cœur de Trélazé.</p>
        <div class="accent-bar"></div>
      </header>
    </div>
  </section>

  <!-- Histoire -->
  <section class="section">
    <div class="container">
      <div class="story-grid reveal">
        <figure class="about-image-wrap">
          <div class="aspect-4-3" style="border-radius:1rem;overflow:hidden">
            <?php mdt_image('', 'Le Marché de Tino — boutique', 'obj-cover', '700x500'); ?>
          </div>
          <div class="about-deco about-deco--br" aria-hidden="true"></div>
          <div class="about-deco about-deco--tl" aria-hidden="true"></div>
        </figure>
        <div>
          <h3 class="font-heading fw-600" style="font-size:1.25rem">Estelle &amp; Tino : une aventure familiale</h3>
          <div style="margin-top:1.25rem;display:flex;flex-direction:column;gap:1rem;font-size:.9375rem;color:var(--muted-fg);line-height:1.625">
            <p>Le Marché de Tino est né de la passion d'<strong style="color:var(--foreground)"><?php echo esc_html($store['owner1']); ?></strong> et de son mari <strong style="color:var(--foreground)"><?php echo esc_html($store['owner2']); ?></strong> pour les saveurs du monde. Installés dans le <?php echo esc_html($store['quartier']); ?> à <?php echo esc_html($store['city']); ?>, au <strong style="color:var(--foreground)"><?php echo esc_html($store['address']); ?></strong>, ils ont ouvert leur épicerie exotique avec l'ambition d'apporter un nouvel élan au quartier.</p>
            <p>Après la fermeture de la précédente boutique, Estelle et Tino ont relevé le défi de redonner vie à ce commerce de proximité. Leur mission : proposer une variété de produits africains, antillais et maghrébins de qualité, tout en valorisant les producteurs locaux de la région d'Anjou.</p>
            <p>Plus qu'un simple commerce, Le Marché de Tino est un lieu de rencontre et de partage, où chaque client est accueilli comme un membre de la famille.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Valeurs -->
  <section class="section section--alt">
    <div class="container">
      <header class="section-header section-header--center reveal">
        <h2>Nos Valeurs</h2>
        <p>Ce qui nous anime au quotidien dans notre épicerie.</p>
        <div class="accent-bar"></div>
      </header>
      <div class="values-grid">
        <?php
        $vals = array(
          array('icon'=>'heart','title'=>'Passion','desc'=>'Nous sélectionnons chaque produit avec soin et passion pour vous offrir le meilleur.','mod'=>'primary'),
          array('icon'=>'users','title'=>'Proximité','desc'=>'Nous croyons en une relation de confiance et de proximité avec nos clients.','mod'=>'secondary'),
          array('icon'=>'globe','title'=>'Diversité','desc'=>'Nous célébrons la richesse des cultures africaine, antillaise et maghrébine.','mod'=>'warning'),
          array('icon'=>'leaf','title'=>'Qualité','desc'=>'Des produits authentiques et de qualité, importés ou produits localement.','mod'=>'secondary'),
          array('icon'=>'hand-heart','title'=>'Solidarité','desc'=>'Nous soutenons les producteurs locaux et les communautés d\'ici et d\'ailleurs.','mod'=>'secondary'),
          array('icon'=>'store','title'=>'Dynamisme','desc'=>'Apporter un souffle nouveau au quartier Quantinière, c\'est notre mission.','mod'=>'primary'),
        );
        foreach ($vals as $i => $v) : ?>
          <article class="card reveal" data-delay="<?php echo ($i%3)+1; ?>">
            <div class="card-body-lg">
              <div class="feature-icon feature-icon--<?php echo $v['mod']; ?>"><i data-lucide="<?php echo esc_attr($v['icon']); ?>"></i></div>
              <h3 class="font-heading text-lg fw-600"><?php echo esc_html($v['title']); ?></h3>
              <p class="text-sm" style="margin-top:.5rem;color:var(--muted-fg);line-height:1.625"><?php echo esc_html($v['desc']); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Lieu vivant -->
  <section class="section">
    <div class="container">
      <div class="story-grid reveal">
        <div style="order:2">
          <h3 class="font-heading fw-600" style="font-size:1.25rem">Un lieu vivant au cœur du quartier</h3>
          <div style="margin-top:1.25rem;display:flex;flex-direction:column;gap:1rem;font-size:.9375rem;color:var(--muted-fg);line-height:1.625">
            <p>Le Marché de Tino, c'est bien plus qu'une épicerie. C'est un point de rencontre pour les habitants du <?php echo esc_html($store['quartier']); ?>, un endroit où l'on échange des recettes, des conseils et des sourires.</p>
            <p>Estelle et Tino mettent un point d'honneur à connaître leurs clients, à les conseiller sur les meilleurs produits et à leur faire découvrir de nouvelles saveurs. Chaque visite au Marché de Tino est une invitation au voyage.</p>
          </div>
        </div>
        <figure class="about-image-wrap" style="order:1">
          <div class="aspect-4-3" style="border-radius:1rem;overflow:hidden">
            <?php mdt_image('', 'Ambiance du Marché de Tino', 'obj-cover', '700x500'); ?>
          </div>
          <div class="about-deco about-deco--bl" aria-hidden="true"></div>
        </figure>
      </div>
    </div>
  </section>

</div>

<?php get_footer(); ?>
