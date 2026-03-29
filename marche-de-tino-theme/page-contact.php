<?php
/**
 * Template Name: Contact
 * @package Marche_de_Tino
 */
get_header();
$store = mdt_store_info();
?>

<section class="section">
  <div class="container">

    <header class="section-header section-header--center reveal">
      <h2>Contactez-nous</h2>
      <p>N'hésitez pas à nous contacter pour toute question ou demande d'information.</p>
      <div class="accent-bar"></div>
    </header>

    <div class="contact-grid">

      <!-- Info -->
      <div>
        <div class="card reveal">
          <div class="contact-info-card">
            <div class="contact-info-item">
              <div class="contact-icon-box contact-icon-box--primary"><i data-lucide="map-pin"></i></div>
              <div><p class="contact-info-label">Adresse</p><address class="contact-info-text"><?php echo esc_html($store['address']); ?><br><?php echo esc_html($store['postal'].' '.$store['city']); ?><br><?php echo esc_html($store['quartier']); ?></address></div>
            </div>
            <div class="contact-info-item">
              <div class="contact-icon-box contact-icon-box--primary"><i data-lucide="phone"></i></div>
              <div><p class="contact-info-label">Téléphone</p><p class="contact-info-text"><?php echo esc_html($store['phone']); ?></p></div>
            </div>
            <div class="contact-info-item">
              <div class="contact-icon-box contact-icon-box--primary"><i data-lucide="mail"></i></div>
              <div><p class="contact-info-label">Email</p><p class="contact-info-text"><?php echo esc_html($store['email']); ?></p></div>
            </div>
            <div class="contact-info-item">
              <div class="contact-icon-box contact-icon-box--secondary"><i data-lucide="clock"></i></div>
              <div>
                <p class="contact-info-label">Horaires</p>
                <dl style="margin-top:.25rem" class="contact-hours">
                  <?php foreach ($store['hours'] as $h) : ?>
                    <div class="footer__hours-row"><dt><?php echo esc_html($h['day']); ?></dt><dd <?php if($h['hours']==='Fermé') echo 'class="closed"'; ?>><?php echo esc_html($h['hours']); ?></dd></div>
                  <?php endforeach; ?>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="contact-actions reveal" style="margin-top:1.25rem">
          <a href="tel:<?php echo esc_attr(str_replace(' ','',$store['phone'])); ?>">
            <span class="btn btn-primary btn-full"><i data-lucide="phone" style="width:1rem;height:1rem"></i> Appeler</span>
          </a>
          <a href="<?php echo esc_url($store['whatsapp_link']); ?>" target="_blank" rel="noopener noreferrer">
            <span class="btn btn-secondary btn-full"><i data-lucide="message-circle" style="width:1rem;height:1rem"></i> WhatsApp</span>
          </a>
        </div>
      </div>

      <!-- Formulaire -->
      <div class="card reveal">
        <div class="modal-inner">
          <h3 class="font-heading text-lg fw-600" style="margin-bottom:1.5rem">Envoyez-nous un message</h3>
          <!-- Remplacez par Contact Form 7 ou WPForms en production -->
          <form id="contact-form" method="post" novalidate>
            <div class="form-row">
              <div class="form-group"><label for="c-name" class="form-label">Nom *</label><input type="text" id="c-name" name="name" placeholder="Votre nom" class="form-input" required></div>
              <div class="form-group"><label for="c-email" class="form-label">Email *</label><input type="email" id="c-email" name="email" placeholder="votre@email.com" class="form-input" required></div>
            </div>
            <div class="form-group"><label for="c-subject" class="form-label">Sujet</label><input type="text" id="c-subject" name="subject" placeholder="Sujet de votre message" class="form-input"></div>
            <div class="form-group"><label for="c-message" class="form-label">Message *</label><textarea id="c-message" name="message" placeholder="Votre message..." class="form-textarea" required></textarea></div>
            <button type="submit" class="btn btn-primary btn-lg"><i data-lucide="send" style="width:1rem;height:1rem"></i> Envoyer le message</button>
          </form>
        </div>
      </div>

    </div>

    <!-- Carte -->
    <div class="card reveal" style="margin-top:2.5rem;overflow:hidden">
      <iframe title="Le Marché de Tino" src="<?php echo esc_url($store['map_embed']); ?>" style="width:100%;height:450px;border:0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

  </div>
</section>

<?php get_footer(); ?>
