<?php
/**
 * Footer — Le Marché de Tino
 * @package Marche_de_Tino
 */
if ( ! defined( 'ABSPATH' ) ) exit;
$store = mdt_store_info();
?>
</main>

<footer class="site-footer" role="contentinfo">
  <div class="footer__grid">

    <!-- Marque -->
    <div class="footer__brand">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" style="margin-bottom:1rem">
        <div class="logo__icon"><span>T</span></div>
        <div class="logo__text"><span class="logo__name" style="color:var(--accent-foreground)">Marché de Tino</span></div>
      </a>
      <p>Votre épicerie exotique au cœur de Trélazé. Produits africains, antillais, maghrébins et locaux.</p>
      <div class="footer__socials">
        <a href="<?php echo esc_url($store['instagram']); ?>" target="_blank" rel="noopener noreferrer" class="footer__social-link" aria-label="Instagram"><i data-lucide="instagram"></i></a>
        <a href="<?php echo esc_url($store['facebook']); ?>" target="_blank" rel="noopener noreferrer" class="footer__social-link" aria-label="Facebook"><i data-lucide="facebook"></i></a>
        <a href="<?php echo esc_url($store['tiktok']); ?>" target="_blank" rel="noopener noreferrer" class="footer__social-link" aria-label="TikTok">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.88-2.88 2.89 2.89 0 012.88-2.88c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2a6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.34-6.34V9.39a8.24 8.24 0 003.76.91V6.85a4.79 4.79 0 01-.01-.16z"/></svg>
        </a>
        <a href="<?php echo esc_url($store['whatsapp_link']); ?>" target="_blank" rel="noopener noreferrer" class="footer__social-link footer__social-link--wa" aria-label="WhatsApp">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </a>
      </div>
    </div>

    <!-- Navigation -->
    <nav aria-label="Footer">
      <h4 class="footer__heading">Navigation</h4>
      <ul class="footer__link-list">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a></li>
        <li><a href="<?php echo esc_url(home_url('/produits/')); ?>">Nos Produits</a></li>
        <li><a href="<?php echo esc_url(home_url('/a-propos/')); ?>">À propos</a></li>
        <li><a href="<?php echo esc_url(home_url('/galerie/')); ?>">Galerie</a></li>
        <li><a href="<?php echo esc_url(home_url('/actualites/')); ?>">Actualités</a></li>
        <li><a href="<?php echo esc_url(home_url('/recettes/')); ?>">Recettes</a></li>
      </ul>
    </nav>

    <!-- Contact -->
    <div>
      <h4 class="footer__heading">Contact</h4>
      <address>
        <div class="footer__contact-item"><i data-lucide="map-pin" style="width:1rem;height:1rem"></i><span><?php echo esc_html($store['address']); ?><br><?php echo esc_html($store['postal'].' '.$store['city']); ?></span></div>
        <div class="footer__contact-item"><i data-lucide="phone" style="width:1rem;height:1rem"></i><span><?php echo esc_html($store['phone']); ?></span></div>
        <div class="footer__contact-item"><i data-lucide="mail" style="width:1rem;height:1rem"></i><span><?php echo esc_html($store['email']); ?></span></div>
      </address>
    </div>

    <!-- Horaires -->
    <div>
      <h4 class="footer__heading">Horaires</h4>
      <dl>
        <?php foreach ($store['hours'] as $h) : ?>
          <div class="footer__hours-row">
            <dt><?php echo esc_html($h['day']); ?></dt>
            <dd <?php if($h['hours']==='Fermé') echo 'class="closed"'; ?>><?php echo esc_html($h['hours']); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </div>

  </div>

  <div class="footer__bottom">
    <p>&copy; <?php echo date('Y'); ?> Le Marché de Tino. Tous droits réservés.</p>
    <p>Épicerie exotique &mdash; <?php echo esc_html($store['quartier'].', '.$store['city']); ?></p>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
