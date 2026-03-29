# Thème WordPress : Le Marché de Tino

Thème WordPress personnalisé pour **Le Marché de Tino**, épicerie exotique à Trélazé.

## 🎨 Caractéristiques

- ✅ HTML5 sémantique
- ✅ CSS pur (sans Tailwind, sans framework)
- ✅ JavaScript Vanilla
- ✅ Responsive (Mobile-first)
- ✅ Performance optimisée
- ✅ Accessibilité (ARIA, navigation clavier)
- ✅ Animations au scroll
- ✅ Menu mobile interactif
- ✅ Galerie d'images avec lightbox
- ✅ Icônes Lucide (CDN)

## 📁 Structure des fichiers

```
marche-de-tino-theme/
├── assets/
│   ├── css/
│   │   ├── global.css         # Variables, reset, typographie
│   │   ├── components.css     # Boutons, cartes, badges, modales
│   │   ├── layout.css         # Header, footer, grilles
│   │   └── pages.css          # Styles spécifiques pages
│   ├── js/
│   │   └── main.js            # Fonctionnalités interactives
│   └── img/                   # Images (à ajouter)
├── inc/
│   └── template-tags.php      # Helpers réutilisables
├── style.css                  # Métadonnées du thème
├── functions.php              # Configuration WordPress
├── header.php                 # En-tête du site
├── footer.php                 # Pied de page
├── index.php                  # Template par défaut
├── front-page.php             # Page d'accueil
├── page-produits.php          # Page Produits
├── page-a-propos.php          # Page À propos
├── page-galerie.php           # Page Galerie
├── page-actualites.php        # Page Actualités
├── page-recettes.php          # Page Recettes
├── page-contact.php           # Page Contact
├── preview.php                # Prévisualisation standalone (dev)
└── README.md                  # Ce fichier
```

## 🚀 Installation

### 1. Prérequis
- WordPress 6.0+ 
- PHP 8.0+
- Serveur Apache/Nginx

### 2. Installation du thème

1. **Télécharger le thème**
   ```bash
   # Copier le dossier dans wp-content/themes/
   cp -r marche-de-tino-theme /chemin/vers/wordpress/wp-content/themes/
   ```

2. **Activer le thème**
   - Connectez-vous à votre administration WordPress
   - Allez dans **Apparence → Thèmes**
   - Activez **Le Marché de Tino**

### 3. Configuration des pages

Créez les pages suivantes dans WordPress :

| Titre de la page | Slug        | Template à sélectionner      |
|------------------|-------------|------------------------------|
| Accueil          | (page d'accueil) | Page d'accueil          |
| Produits         | `produits`  | Produits                     |
| À propos         | `a-propos`  | À propos                     |
| Galerie          | `galerie`   | Galerie                      |
| Actualités       | `actualites`| Actualités                   |
| Recettes         | `recettes`  | Recettes                     |
| Contact          | `contact`   | Contact                      |

**Important** : Dans **Réglages → Lecture**, définissez la page "Accueil" comme page d'accueil statique.

### 4. Configuration du menu

1. Allez dans **Apparence → Menus**
2. Créez un menu "Menu Principal"
3. Ajoutez toutes les pages ci-dessus
4. Assignez le menu à l'emplacement **"Menu Principal"**

## 🖼️ Remplacement des images placeholder

Les images utilisent actuellement des placeholders. Pour les remplacer :

### Méthode 1 : Via les images à la une WordPress
1. Pour chaque page/produit, définissez une **Image à la une**
2. Le thème utilisera automatiquement cette image

### Méthode 2 : Modifier le fichier `inc/template-tags.php`

Dans la fonction `mdt_image()`, remplacez les placeholders par vos vraies images :

```php
function mdt_image( $src = '', $alt = '', $class = '', $size = '400x300' ) {
  if ( $src ) {
    echo '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" class="' . esc_attr( $class ) . '" loading="lazy">';
  } else {
    // Remplacez cette ligne par vos vraies images :
    $default_image = get_template_directory_uri() . '/assets/img/default-' . $size . '.jpg';
    echo '<img src="' . esc_url( $default_image ) . '" alt="' . esc_attr( $alt ) . '" class="' . esc_attr( $class ) . '" loading="lazy">';
  }
}
```

## 🎨 Personnalisation

### Couleurs

Les couleurs du thème sont définies dans `/assets/css/global.css` :

```css
:root {
  --primary: hsl(30, 70%, 50%);      /* Orange principal */
  --secondary: hsl(140, 65%, 45%);   /* Vert secondaire */
  --accent: hsl(25, 15%, 10%);       /* Accent sombre */
  --background: hsl(40, 35%, 97%);   /* Fond clair */
  /* ... */
}
```

### Typographie

- **Titre** : Playfair Display (Google Fonts)
- **Corps** : Inter (Google Fonts)

Pour changer, modifiez les variables dans `global.css` :

```css
--font-heading: 'VotrePolice', serif;
--font-body: 'VotrePolice', sans-serif;
```

## 🧩 Données statiques

Les données (produits, actualités, galerie, recettes) sont actuellement statiques dans `/inc/template-tags.php`.

### Pour utiliser des données dynamiques :

1. **Custom Post Types (CPT)**
   - Créez des CPT pour Produits, Actualités, Recettes
   - Utilisez ACF (Advanced Custom Fields) pour les champs personnalisés

2. **Modifier les fonctions helper**
   ```php
   function mdt_get_products() {
     $args = array('post_type' => 'produit', 'posts_per_page' => -1);
     return get_posts($args);
   }
   ```

## 📱 Preview standalone (développement)

Le fichier `preview.php` permet de tester le thème sans WordPress :

```bash
cd marche-de-tino-theme
php -S localhost:8088
# Ouvrir http://localhost:8088/preview.php
```

Navigation :
- `http://localhost:8088/preview.php` → Accueil
- `http://localhost:8088/preview.php?page=produits` → Produits
- `http://localhost:8088/preview.php?page=galerie` → Galerie
- etc.

## 🛠️ Développement

### Structure CSS modulaire

- `global.css` : Variables, reset, utilitaires
- `components.css` : Composants réutilisables
- `layout.css` : Structure globale
- `pages.css` : Styles spécifiques aux pages

### JavaScript

Toutes les fonctionnalités sont dans `/assets/js/main.js` :
- Menu mobile
- Galerie avec lightbox
- Filtres galerie
- Animations scroll
- Validation formulaire

## 🐛 Dépannage

### Les icônes Lucide ne s'affichent pas
- Vérifiez que le CDN Lucide est bien chargé
- Vérifiez la console du navigateur

### Les images ne s'affichent pas
- Vérifiez que les chemins sont corrects
- Remplacez les placeholders par vos vraies images

### Le menu ne fonctionne pas
- Vérifiez que `main.js` est bien chargé
- Vérifiez qu'il n'y a pas d'erreurs JavaScript dans la console

## 📞 Support

Pour toute question concernant le thème, contactez le développeur.

## 📄 Licence

Ce thème est propriétaire et développé spécifiquement pour **Le Marché de Tino**.

---

**Développé avec ❤️ pour Le Marché de Tino**
