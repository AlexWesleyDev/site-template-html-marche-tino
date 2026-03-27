<?php
/**
 * Template principal (fallback)
 * Si aucun template plus spécifique n'est trouvé, WordPress utilise celui-ci.
 *
 * @package Marche_de_Tino
 */

get_header();
?>

<section class="py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center">
    <h1 class="font-heading text-3xl font-semibold text-[var(--foreground)] mb-4">Le Marché de Tino</h1>
    <p class="text-[var(--muted-foreground)] font-body">Bienvenue sur notre site. Choisissez une page dans le menu ci-dessus.</p>
  </div>
</section>

<?php
get_footer();
