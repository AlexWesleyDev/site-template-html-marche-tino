<?php
/**
 * Template Tags & Helpers
 * Fonctions réutilisables pour les templates.
 *
 * @package Marche_de_Tino
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Affiche une image placeholder ou une vraie image.
 * Utilise un fond grisé avec texte si pas d'image réelle.
 *
 * @param string $src        URL de l'image (vide = placeholder)
 * @param string $alt        Texte alternatif
 * @param string $class      Classes CSS additionnelles
 * @param string $size       Dimensions pour placeholder (ex: '400x300')
 */
function mdt_image( $src = '', $alt = '', $class = '', $size = '400x300' ) {
  if ( $src ) {
    echo '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" class="' . esc_attr( $class ) . '" loading="lazy" />';
  } else {
    // Placeholder généré via un service ou un div coloré
    $dims = explode( 'x', $size );
    $w = isset( $dims[0] ) ? intval( $dims[0] ) : 400;
    $h = isset( $dims[1] ) ? intval( $dims[1] ) : 300;
    echo '<img src="https://placehold.co/' . $w . 'x' . $h . '/f5e6d3/c2854a?text=' . urlencode( $alt ?: 'Image' ) . '&font=playfair-display" alt="' . esc_attr( $alt ) . '" class="' . esc_attr( $class ) . '" loading="lazy" />';
  }
}

/**
 * Retourne le badge de catégorie pour un produit.
 */
function mdt_category_badge( $category ) {
  $labels = array(
    'africain'  => 'Africain',
    'antillais' => 'Antillais',
    'maghrebin' => 'Maghrébin',
    'local'     => 'Local',
    'vetement'  => 'Vêtement',
  );
  $label = isset( $labels[ $category ] ) ? $labels[ $category ] : $category;
  echo '<span class="badge badge-cat-' . esc_attr( $category ) . '">' . esc_html( $label ) . '</span>';
}

/**
 * Retourne le badge de difficulté pour une recette.
 */
function mdt_difficulty_badge( $difficulty ) {
  $class = 'badge-facile';
  if ( $difficulty === 'Moyen' ) $class = 'badge-moyen';
  if ( $difficulty === 'Difficile' ) $class = 'badge-difficile';
  echo '<span class="badge ' . esc_attr( $class ) . '">' . esc_html( $difficulty ) . '</span>';
}

/**
 * Retourne les données statiques des produits.
 * À remplacer plus tard par des Custom Post Types ou ACF.
 */
function mdt_get_products() {
  return array(
    array(
      'id' => 1, 'name' => 'Banane Plantain', 'category' => 'africain',
      'description' => 'Bananes plantain fraîches, idéales pour l\'alloco et le foutou.',
      'image' => '', // À REMPLACER : mettre le chemin vers votre image locale
      'isNew' => true, 'hasRecipe' => true,
    ),
    array(
      'id' => 2, 'name' => 'Semoule de Couscous', 'category' => 'maghrebin',
      'description' => 'Semoule fine pour un couscous traditionnel authentique.',
      'image' => '',
      'isNew' => false, 'hasRecipe' => true,
    ),
    array(
      'id' => 3, 'name' => 'Épices Africaines', 'category' => 'africain',
      'description' => 'Mélange d\'épices traditionnelles pour vos plats africains.',
      'image' => '',
      'isNew' => false, 'hasRecipe' => false,
    ),
    array(
      'id' => 4, 'name' => 'Miel Local d\'Anjou', 'category' => 'local',
      'description' => 'Miel artisanal produit localement en Anjou, saveur florale.',
      'image' => '',
      'isNew' => true, 'hasRecipe' => false,
    ),
    array(
      'id' => 5, 'name' => 'Fruit de la Passion', 'category' => 'antillais',
      'description' => 'Fruits de la passion frais et parfumés des Antilles.',
      'image' => '',
      'isNew' => false, 'hasRecipe' => true,
    ),
    array(
      'id' => 6, 'name' => 'Manioc Surgelé', 'category' => 'africain',
      'description' => 'Manioc prêt à cuisiner, parfait pour l\'attiéké et le foutou.',
      'image' => '',
      'isNew' => false, 'hasRecipe' => true,
    ),
    array(
      'id' => 7, 'name' => 'Papaye Fraîche', 'category' => 'antillais',
      'description' => 'Papaye mûre et sucrée, riche en vitamines.',
      'image' => '',
      'isNew' => false, 'hasRecipe' => false,
    ),
    array(
      'id' => 8, 'name' => 'Dattes Medjool', 'category' => 'maghrebin',
      'description' => 'Dattes premium moelleuses et fondantes du Maghreb.',
      'image' => '',
      'isNew' => true, 'hasRecipe' => false,
    ),
    array(
      'id' => 9, 'name' => 'Tissu Wax Africain', 'category' => 'vetement',
      'description' => 'Tissu wax authentique aux motifs traditionnels colorés.',
      'image' => '',
      'isNew' => false, 'hasRecipe' => false,
    ),
    array(
      'id' => 10, 'name' => 'Savon Artisanal', 'category' => 'local',
      'description' => 'Savon naturel fabriqué localement avec des ingrédients bio.',
      'image' => '',
      'isNew' => false, 'hasRecipe' => false,
    ),
    array(
      'id' => 11, 'name' => 'Piment Antillais', 'category' => 'antillais',
      'description' => 'Piment frais des Antilles pour relever vos plats créoles.',
      'image' => '',
      'isNew' => false, 'hasRecipe' => true,
    ),
    array(
      'id' => 12, 'name' => 'Huile de Palme', 'category' => 'africain',
      'description' => 'Huile de palme rouge artisanale pour la cuisine africaine.',
      'image' => '',
      'isNew' => false, 'hasRecipe' => true,
    ),
  );
}

/**
 * Retourne les actualités statiques.
 * À remplacer par des articles WordPress (catégorie "Actualités").
 */
function mdt_get_news() {
  return array(
    array(
      'id' => 1, 'title' => 'Grand Arrivage de Produits Frais !',
      'date' => '2025-01-15', 'tag' => 'Arrivage',
      'image' => '',
      'excerpt' => 'Découvrez notre nouvel arrivage de fruits tropicaux, épices et produits frais directement importés.',
      'content' => 'Nous sommes ravis de vous annoncer l\'arrivée de nombreux produits frais cette semaine. Bananes plantain, patates douces, ignames, et bien d\'autres vous attendent en rayon.',
    ),
    array(
      'id' => 2, 'title' => 'Promotion Spéciale Ramadan',
      'date' => '2025-02-25', 'tag' => 'Promotion',
      'image' => '',
      'excerpt' => 'Profitez de nos offres spéciales sur les produits maghrébins pour le Ramadan.',
      'content' => 'À l\'occasion du mois sacré du Ramadan, Le Marché de Tino vous propose des réductions sur toute notre gamme de produits maghrébins : dattes, semoule, épices, et plus encore.',
    ),
    array(
      'id' => 3, 'title' => 'Ouverture Officielle du Marché de Tino',
      'date' => '2024-11-10', 'tag' => 'Événement',
      'image' => '',
      'excerpt' => 'Le Marché de Tino ouvre ses portes dans le quartier Quantinière à Trélazé.',
      'content' => 'Estelle et Tino sont heureux de vous accueillir dans leur nouvelle épicerie exotique. Venez découvrir une large gamme de produits africains, antillais et maghrébins.',
    ),
    array(
      'id' => 4, 'title' => 'Nouveaux Produits Antillais',
      'date' => '2025-03-05', 'tag' => 'Nouveau',
      'image' => '',
      'excerpt' => 'Rhum arrangé, épices créoles, fruits tropicaux... Les Antilles s\'invitent chez vous !',
      'content' => 'Nous élargissons notre gamme antillaise avec de nouveaux produits : sauce chien maison, colombo, fruits de la passion, et bien plus.',
    ),
    array(
      'id' => 5, 'title' => 'Produits Locaux : Miel d\'Anjou',
      'date' => '2025-01-28', 'tag' => 'Local',
      'image' => '',
      'excerpt' => 'Découvrez notre sélection de miel artisanal produit en Anjou.',
      'content' => 'Le Marché de Tino soutient aussi les producteurs locaux. Retrouvez notre gamme de miels d\'Anjou, savons artisanaux et biscuits régionaux.',
    ),
  );
}

/**
 * Retourne les images de galerie statiques.
 */
function mdt_get_gallery() {
  return array(
    array( 'id' => 1, 'src' => '', 'alt' => 'Intérieur de la boutique', 'category' => 'boutique' ),
    array( 'id' => 2, 'src' => '', 'alt' => 'Rayon épices',          'category' => 'produits' ),
    array( 'id' => 3, 'src' => '', 'alt' => 'Fruits tropicaux',      'category' => 'produits' ),
    array( 'id' => 4, 'src' => '', 'alt' => 'Étal de légumes',       'category' => 'boutique' ),
    array( 'id' => 5, 'src' => '', 'alt' => 'Bananes plantain',      'category' => 'produits' ),
    array( 'id' => 6, 'src' => '', 'alt' => 'Couscous maison',       'category' => 'produits' ),
    array( 'id' => 7, 'src' => '', 'alt' => 'Miel local',            'category' => 'produits' ),
    array( 'id' => 8, 'src' => '', 'alt' => 'Rayons colorés',        'category' => 'boutique' ),
    array( 'id' => 9, 'src' => '', 'alt' => 'Fruits exotiques frais','category' => 'produits' ),
    array( 'id' => 10,'src' => '', 'alt' => 'Assortiment de fruits', 'category' => 'produits' ),
    array( 'id' => 11,'src' => '', 'alt' => 'Cuisine africaine',     'category' => 'ambiance' ),
    array( 'id' => 12,'src' => '', 'alt' => 'Ambiance du marché',    'category' => 'ambiance' ),
  );
}

/**
 * Retourne les recettes statiques.
 */
function mdt_get_recipes() {
  return array(
    array(
      'id' => 1, 'name' => 'Alloco (Bananes Plantain Frites)',
      'product' => 'Banane Plantain', 'duration' => '20 min', 'difficulty' => 'Facile',
      'image' => '',
      'ingredients' => array( 'Bananes plantain mûres', 'Huile de palme ou huile végétale', 'Sel', 'Piment (optionnel)' ),
      'steps' => array(
        'Épluchez les bananes plantain et coupez-les en rondelles épaisses.',
        'Faites chauffer l\'huile dans une poêle profonde.',
        'Faites frire les rondelles jusqu\'à ce qu\'elles soient dorées de chaque côté.',
        'Égouttez sur du papier absorbant et salez.',
      ),
      'video' => 'https://www.youtube.com/watch?v=example1',
    ),
    array(
      'id' => 2, 'name' => 'Couscous Royal',
      'product' => 'Semoule de Couscous', 'duration' => '1h30', 'difficulty' => 'Moyen',
      'image' => '',
      'ingredients' => array( 'Semoule de couscous', 'Légumes variés', 'Viande (agneau, poulet)', 'Pois chiches', 'Épices (ras el hanout, cumin)', 'Huile d\'olive' ),
      'steps' => array(
        'Préparez le bouillon avec les légumes et la viande.',
        'Faites cuire la semoule à la vapeur en l\'aérant régulièrement.',
        'Ajoutez les pois chiches au bouillon.',
        'Servez la semoule avec le bouillon, les légumes et la viande.',
      ),
      'video' => 'https://www.youtube.com/watch?v=example2',
    ),
    array(
      'id' => 3, 'name' => 'Jus de Fruit de la Passion',
      'product' => 'Fruit de la Passion', 'duration' => '10 min', 'difficulty' => 'Facile',
      'image' => '',
      'ingredients' => array( '6 fruits de la passion', '500ml d\'eau', 'Sucre de canne', 'Glaçons' ),
      'steps' => array(
        'Coupez les fruits de la passion en deux et récupérez la pulpe.',
        'Mixez la pulpe avec l\'eau.',
        'Filtrez si désiré, ajoutez le sucre et mélangez.',
        'Servez frais avec des glaçons.',
      ),
      'video' => 'https://www.youtube.com/watch?v=example3',
    ),
    array(
      'id' => 4, 'name' => 'Attiéké',
      'product' => 'Manioc Surgelé', 'duration' => '30 min', 'difficulty' => 'Facile',
      'image' => '',
      'ingredients' => array( 'Manioc', 'Sel', 'Huile', 'Poisson grillé (accompagnement)' ),
      'steps' => array(
        'Faites décongeler le manioc.',
        'Faites cuire à la vapeur pendant 15 minutes.',
        'Aérez la semoule de manioc à la fourchette.',
        'Servez avec du poisson grillé et de l\'alloco.',
      ),
      'video' => 'https://www.youtube.com/watch?v=example4',
    ),
  );
}
