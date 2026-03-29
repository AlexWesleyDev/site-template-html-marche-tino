<?php
/**
 * Template Name: Actualités
 * @package Marche_de_Tino
 */
get_header();
$news = mdt_get_news();
usort($news, function($a,$b){ return strtotime($b['date'])-strtotime($a['date']); });
?>

<section class="section">
  <div class="container">

    <header class="section-header section-header--center reveal">
      <h2>Actualités &amp; Promotions</h2>
      <p>Restez informé de nos dernières nouveautés, arrivages et événements.</p>
      <div class="accent-bar"></div>
    </header>

    <?php if (!empty($news)) : $f = $news[0]; ?>
    <!-- Featured -->
    <article class="card news-featured reveal" data-modal-target="modal-news-<?php echo $f['id']; ?>" style="cursor:pointer">
      <div class="img-zoom" style="position:relative">
        <?php mdt_image($f['image'], $f['title'], 'obj-cover', '600x400'); ?>
        <div style="position:absolute;top:1rem;left:1rem"><?php mdt_tag_badge($f['tag']); ?></div>
      </div>
      <div class="news-featured__content">
        <div class="news-date"><i data-lucide="calendar"></i><time datetime="<?php echo esc_attr($f['date']); ?>"><?php echo date_i18n('j F Y', strtotime($f['date'])); ?></time></div>
        <h3 class="font-heading fw-600" style="font-size:1.25rem;margin-top:.75rem"><?php echo esc_html($f['title']); ?></h3>
        <p class="text-sm" style="margin-top:.75rem;color:var(--muted-fg);line-height:1.625"><?php echo esc_html($f['excerpt']); ?></p>
        <div style="margin-top:1.25rem"><span class="btn btn-outline btn-sm">Lire l'article <i data-lucide="chevron-right" style="width:.875rem;height:.875rem"></i></span></div>
      </div>
    </article>
    <?php endif; ?>

    <!-- Grid -->
    <div class="news-grid">
      <?php foreach (array_slice($news,1) as $i => $a) : ?>
        <article class="card card-flex reveal" data-delay="<?php echo $i+1; ?>" data-modal-target="modal-news-<?php echo $a['id']; ?>" style="cursor:pointer">
          <div class="img-zoom aspect-16-10" style="position:relative">
            <?php mdt_image($a['image'], $a['title'], 'obj-cover', '600x400'); ?>
            <div style="position:absolute;top:.75rem;left:.75rem"><?php mdt_tag_badge($a['tag']); ?></div>
          </div>
          <div class="card-body">
            <div class="news-date"><i data-lucide="calendar"></i><time datetime="<?php echo esc_attr($a['date']); ?>"><?php echo date_i18n('j F Y', strtotime($a['date'])); ?></time></div>
            <h3 class="font-heading text-base fw-600" style="margin-top:.5rem"><?php echo esc_html($a['title']); ?></h3>
            <p class="text-sm line-clamp-2" style="margin-top:.5rem;color:var(--muted-fg);line-height:1.625"><?php echo esc_html($a['excerpt']); ?></p>
            <div class="card-footer-push"><span class="link-inline">Lire la suite <i data-lucide="chevron-right"></i></span></div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- Modals -->
<?php foreach ($news as $a) : ?>
<div id="modal-news-<?php echo $a['id']; ?>" class="modal-overlay">
  <div class="modal-content">
    <button class="modal-close" aria-label="Fermer">&times;</button>
    <div class="modal-inner">
      <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.5rem">
        <?php mdt_tag_badge($a['tag']); ?>
        <time class="text-xs" style="color:var(--muted-fg)" datetime="<?php echo esc_attr($a['date']); ?>"><?php echo date_i18n('j F Y', strtotime($a['date'])); ?></time>
      </div>
      <h3 class="font-heading text-xl fw-600" style="margin-bottom:1rem"><?php echo esc_html($a['title']); ?></h3>
      <div class="aspect-16-9" style="border-radius:var(--radius);overflow:hidden;margin-bottom:1rem">
        <?php mdt_image($a['image'], $a['title'], 'obj-cover', '600x340'); ?>
      </div>
      <p style="font-size:.9375rem;color:var(--foreground);line-height:1.625"><?php echo esc_html($a['content']); ?></p>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?php get_footer(); ?>
