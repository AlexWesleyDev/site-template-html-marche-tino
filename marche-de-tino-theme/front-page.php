<?php
/**
 * Template Name: Page d'accueil
 * @package Marche_de_Tino
 */
get_header();
$store    = mdt_store_info();
$products = mdt_get_products();
$news     = mdt_get_news();
usort($news, function($a,$b){ return strtotime($b['date'])-strtotime($a['date']); });
$feat_products = array_slice($products, 0, 6);
$latest_news   = array_slice($news, 0, 3);
?>

<!-- ==================== HERO ==================== -->
<section class="hero">
  <div class="hero__bg">
    <?php mdt_image('', 'Le Marché de Tino — Boutique', 'obj-cover', '1600x900'); ?>
    <div class="hero__overlay"></div>
    <div class="hero__overlay2"></div>
  </div>
  <div class="hero__content">
    <div class="hero__inner reveal">
      <span class="badge hero__badge">
        <i data-lucide="map-pin" style="width:.75rem;height:.75rem"></i>
        <?php echo esc_html($store['quartier'].', '.$store['city']); ?>
      </span>
      <h1 class="hero__title">Bienvenue au <span>Marché de Tino</span></h1>
      <p class="hero__desc">
        Votre épicerie exotique à Trélazé. Découvrez une grande variété de produits
        africains, antillais et maghrébins, ainsi que des produits locaux d'Anjou.
      </p>
      <div class="hero__actions">
        <a href="<?php echo esc_url(home_url('/produits/')); ?>" class="btn btn-primary btn-lg">
          Découvrir nos produits <i data-lucide="arrow-right" style="width:1rem;height:1rem"></i>
        </a>
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-hero btn-lg">
          <i data-lucide="phone" style="width:1rem;height:1rem"></i> Nous contacter
        </a>
      </div>
      <div class="hero__meta">
        <span class="hero__meta-item"><i data-lucide="clock" style="width:1rem;height:1rem"></i> Lun-Sam : 9h-19h</span>
        <span class="hero__meta-item"><i data-lucide="map-pin" style="width:1rem;height:1rem"></i> <?php echo esc_html($store['address']); ?></span>
      </div>
    </div>
  </div>
</section>

<!-- ==================== CATEGORIES ==================== -->
<section class="section">
  <div class="container">
    <header class="section-header section-header--center reveal">
      <h2>Un monde de saveurs à votre porte</h2>
      <p>Le Marché de Tino vous propose le meilleur de l'Afrique, des Antilles et du Maghreb, avec une touche locale pour satisfaire toutes les envies.</p>
      <div class="accent-bar"></div>
    </header>
    <div class="features-grid">
      <?php
      $cats = array(
        array('icon'=>'globe','title'=>'Produits Africains','desc'=>'Manioc, banane plantain, épices, sauces et bien plus encore.','mod'=>'primary'),
        array('icon'=>'leaf','title'=>'Produits Antillais','desc'=>'Fruits tropicaux, piments, épices créoles et spécialités.','mod'=>'secondary'),
        array('icon'=>'star','title'=>'Produits Maghrébins','desc'=>'Couscous, dattes, olives, épices et pâtisseries orientales.','mod'=>'warning'),
        array('icon'=>'heart','title'=>'Produits Locaux','desc'=>'Miel d\'Anjou, savons artisanaux, biscuits régionaux.','mod'=>'earth'),
      );
      foreach ($cats as $i => $c) : ?>
        <article class="card reveal" data-delay="<?php echo $i+1; ?>">
          <div class="card-body-lg">
            <div class="feature-icon feature-icon--<?php echo $c['mod']; ?>">
              <i data-lucide="<?php echo esc_attr($c['icon']); ?>"></i>
            </div>
            <h3 class="font-heading text-lg fw-600"><?php echo esc_html($c['title']); ?></h3>
            <p class="text-sm" style="margin-top:.5rem;color:var(--muted-fg);line-height:1.625"><?php echo esc_html($c['desc']); ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ==================== PRODUITS PHARES ==================== -->
<section class="section section--alt">
  <div class="container">
    <div class="section-row reveal">
      <div>
        <h2 class="font-heading fw-600" style="font-size:1.5rem">Nos produits phares</h2>
        <p class="text-base" style="margin-top:.75rem;color:var(--muted-fg)">Découvrez notre sélection de produits populaires</p>
        <div class="accent-bar" style="margin-top:1rem;width:4rem;height:.25rem;border-radius:9999px;background:var(--primary)"></div>
      </div>
      <a href="<?php echo esc_url(home_url('/produits/')); ?>" class="btn btn-outline">
        Voir tous les produits <i data-lucide="arrow-right" style="width:1rem;height:1rem"></i>
      </a>
    </div>
    <div class="products-grid" style="max-width:calc(3*26rem + 2*1.25rem)">
      <?php foreach ($feat_products as $i => $p) : ?>
        <article class="card card-flex reveal" data-delay="<?php echo ($i%3)+1; ?>">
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

<!-- ==================== ACTUALITES ==================== -->
<section class="section">
  <div class="container">
    <div class="section-row reveal">
      <div>
        <h2 class="font-heading fw-600" style="font-size:1.5rem">Actualités &amp; Promotions</h2>
        <p class="text-base" style="margin-top:.75rem;color:var(--muted-fg)">Restez informé de nos dernières nouveautés</p>
        <div style="margin-top:1rem;width:4rem;height:.25rem;border-radius:9999px;background:var(--primary)"></div>
      </div>
      <a href="<?php echo esc_url(home_url('/actualites/')); ?>" class="btn btn-outline">
        Toutes les actualités <i data-lucide="arrow-right" style="width:1rem;height:1rem"></i>
      </a>
    </div>
    <div class="news-grid">
      <?php foreach ($latest_news as $i => $a) : ?>
        <article class="card card-flex reveal" data-delay="<?php echo $i+1; ?>">
          <div class="img-zoom aspect-16-10" style="position:relative">
            <?php mdt_image($a['image'], $a['title'], 'obj-cover', '600x400'); ?>
            <div style="position:absolute;top:.75rem;left:.75rem">
              <?php mdt_tag_badge($a['tag']); ?>
            </div>
          </div>
          <div class="card-body">
            <time class="text-xs" style="color:var(--muted-fg)" datetime="<?php echo esc_attr($a['date']); ?>">
              <?php echo date_i18n('j F Y', strtotime($a['date'])); ?>
            </time>
            <h3 class="font-heading text-base fw-600" style="margin-top:.5rem"><?php echo esc_html($a['title']); ?></h3>
            <p class="text-sm line-clamp-2" style="margin-top:.5rem;color:var(--muted-fg);line-height:1.625"><?php echo esc_html($a['excerpt']); ?></p>
            <div class="card-footer-push">
              <a href="<?php echo esc_url(home_url('/actualites/')); ?>" class="link-inline">
                Lire la suite <i data-lucide="chevron-right"></i>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ==================== CTA SOCIAL ==================== -->
<section class="section section--alt">
  <div class="container">
    <div class="cta-social reveal">
      <div class="cta-social__inner">
        <h2 class="font-heading fw-600" style="font-size:1.5rem">Suivez-nous sur les réseaux sociaux</h2>
        <p class="text-base">Restez connecté avec Le Marché de Tino. Retrouvez nos arrivages, promotions et recettes.</p>
        <div class="cta-social__actions">
          <a href="<?php echo esc_url($store['instagram']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-hero btn-lg"><i data-lucide="instagram" style="width:1.25rem;height:1.25rem"></i> Instagram</a>
          <a href="<?php echo esc_url($store['facebook']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-hero btn-lg"><i data-lucide="facebook" style="width:1.25rem;height:1.25rem"></i> Facebook</a>
          <a href="<?php echo esc_url($store['whatsapp_link']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-hero btn-lg"><i data-lucide="phone" style="width:1.25rem;height:1.25rem"></i> WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== MAP ==================== -->
<section class="section">
  <div class="container">
    <header class="section-header section-header--center reveal">
      <h2>Venez nous rendre visite</h2>
      <p>Nous sommes situés au cœur du quartier Quantinière à Trélazé.</p>
      <div class="accent-bar"></div>
    </header>
    <div class="map-grid reveal">
      <div>
        <div class="card">
          <div class="contact-info-card">
            <div class="contact-info-item">
              <div class="contact-icon-box contact-icon-box--primary"><i data-lucide="map-pin"></i></div>
              <div><p class="contact-info-label">Adresse</p><p class="contact-info-text"><?php echo esc_html($store['address']); ?><br><?php echo esc_html($store['postal'].' '.$store['city']); ?></p></div>
            </div>
            <div class="contact-info-item">
              <div class="contact-icon-box contact-icon-box--primary"><i data-lucide="phone"></i></div>
              <div><p class="contact-info-label">Téléphone</p><p class="contact-info-text"><?php echo esc_html($store['phone']); ?></p></div>
            </div>
            <div class="contact-info-item">
              <div class="contact-icon-box contact-icon-box--secondary"><i data-lucide="clock"></i></div>
              <div><p class="contact-info-label">Horaires</p><p class="contact-info-text">Lundi - Samedi : 9h00 - 19h00<br>Dimanche : Fermé</p></div>
            </div>
          </div>
        </div>
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-primary btn-lg btn-full" style="margin-top:1.25rem">
          <i data-lucide="shopping-bag" style="width:1rem;height:1rem"></i> Planifier votre visite
        </a>
      </div>
      <div class="card" style="overflow:hidden">
        <iframe title="Le Marché de Tino" src="<?php echo esc_url($store['map_embed']); ?>" class="map-embed" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
