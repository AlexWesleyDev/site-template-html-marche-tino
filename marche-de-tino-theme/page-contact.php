<?php
/**
 * Template Name: Contact
 * Page de contact avec formulaire, infos et carte.
 *
 * @package Marche_de_Tino
 */

get_header();
$store = mdt_store_info();
?>

<section class="py-12 md:py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="section-header center reveal">
      <h2>Contactez-nous</h2>
      <p>N'hésitez pas à nous contacter pour toute question ou demande d'information.</p>
      <div class="accent-bar"></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-8">

      <!-- Informations de contact -->
      <div class="lg:col-span-2 space-y-5">
        <div class="card reveal">
          <div class="p-6 space-y-6">

            <div class="flex items-start gap-3">
              <div class="w-10 h-10 rounded-lg bg-primary/[0.1] flex items-center justify-center shrink-0">
                <i data-lucide="map-pin" class="w-5 h-5 text-primary"></i>
              </div>
              <div>
                <h4 class="font-heading text-sm font-semibold text-[var(--foreground)]">Adresse</h4>
                <address class="text-sm font-body text-muted-foreground mt-0.5 not-italic">
                  <?php echo esc_html( $store['address'] ); ?><br>
                  <?php echo esc_html( $store['postal'] . ' ' . $store['city'] ); ?><br>
                  <?php echo esc_html( $store['quartier'] ); ?>
                </address>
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
              <div class="w-10 h-10 rounded-lg bg-primary/[0.1] flex items-center justify-center shrink-0">
                <i data-lucide="mail" class="w-5 h-5 text-primary"></i>
              </div>
              <div>
                <h4 class="font-heading text-sm font-semibold text-[var(--foreground)]">Email</h4>
                <p class="text-sm font-body text-muted-foreground mt-0.5"><?php echo esc_html( $store['email'] ); ?></p>
              </div>
            </div>

            <div class="flex items-start gap-3">
              <div class="w-10 h-10 rounded-lg bg-secondary/[0.1] flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-5 h-5 text-secondary"></i>
              </div>
              <div>
                <h4 class="font-heading text-sm font-semibold text-[var(--foreground)]">Horaires</h4>
                <dl class="mt-1 space-y-1">
                  <?php foreach ( $store['hours'] as $h ) : ?>
                    <div class="flex justify-between text-sm font-body gap-4">
                      <dt class="text-muted-foreground"><?php echo esc_html( $h['day'] ); ?></dt>
                      <dd class="<?php echo $h['hours'] === 'Fermé' ? 'text-destructive' : 'text-[var(--foreground)]'; ?>">
                        <?php echo esc_html( $h['hours'] ); ?>
                      </dd>
                    </div>
                  <?php endforeach; ?>
                </dl>
              </div>
            </div>

          </div>
        </div>

        <!-- Boutons d'action rapide -->
        <div class="flex gap-3 reveal">
          <a href="tel:<?php echo esc_attr( str_replace( ' ', '', $store['phone'] ) ); ?>" class="flex-1">
            <span class="btn btn-primary btn-full"><i data-lucide="phone" class="w-4 h-4"></i> Appeler</span>
          </a>
          <a href="<?php echo esc_url( $store['whatsapp_link'] ); ?>" target="_blank" rel="noopener noreferrer" class="flex-1">
            <span class="btn btn-secondary btn-full"><i data-lucide="message-circle" class="w-4 h-4"></i> WhatsApp</span>
          </a>
        </div>
      </div>

      <!-- Formulaire de contact -->
      <div class="lg:col-span-3">
        <div class="card reveal">
          <div class="p-6 md:p-8">
            <h3 class="font-heading text-lg font-semibold text-[var(--foreground)] mb-6">
              Envoyez-nous un message
            </h3>

            <!--
              FORMULAIRE
              En production WordPress, remplacez par Contact Form 7 ou WPForms :
              <?php // echo do_shortcode('[contact-form-7 id="XXX"]'); ?>
            -->
            <form id="contact-form" method="post" novalidate>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="form-group">
                  <label for="contact-name" class="form-label">Nom *</label>
                  <input type="text" id="contact-name" name="name" placeholder="Votre nom" class="form-input" required />
                </div>
                <div class="form-group">
                  <label for="contact-email" class="form-label">Email *</label>
                  <input type="email" id="contact-email" name="email" placeholder="votre@email.com" class="form-input" required />
                </div>
              </div>
              <div class="form-group">
                <label for="contact-subject" class="form-label">Sujet</label>
                <input type="text" id="contact-subject" name="subject" placeholder="Sujet de votre message" class="form-input" />
              </div>
              <div class="form-group">
                <label for="contact-message" class="form-label">Message *</label>
                <textarea id="contact-message" name="message" placeholder="Votre message..." class="form-textarea" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary btn-lg">
                <i data-lucide="send" class="w-4 h-4"></i>
                Envoyer le message
              </button>
            </form>

          </div>
        </div>
      </div>

    </div>

    <!-- Carte Google Maps -->
    <div class="mt-10 reveal">
      <div class="card overflow-hidden">
        <iframe
          title="Le Marché de Tino - Localisation"
          src="<?php echo esc_url( $store['map_embed'] ); ?>"
          width="100%" height="450"
          style="border:0;"
          allowfullscreen loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>

  </div>
</section>

<?php get_footer(); ?>
