# Le Marché de Tino — Thème WordPress

## Structure du thème

```
marche-de-tino-theme/
├── style.css                  ← Déclaration du thème WordPress
├── functions.php              ← Setup : menus, scripts, Tailwind CDN, helpers
├── header.php                 ← Barre info + Navbar + ouverture <main>
├── footer.php                 ← Footer complet + fermeture </main>
├── index.php                  ← Template fallback
├── front-page.php             ← Page d'accueil (Hero, Catégories, Produits, Actualités, CTA, Map)
├── page-produits.php          ← Page Produits (recherche + filtres catégories)
├── page-a-propos.php          ← Page À propos (histoire, valeurs)
├── page-galerie.php           ← Page Galerie (grille + lightbox)
├── page-actualites.php        ← Page Actualités (featured + modales)
├── page-contact.php           ← Page Contact (formulaire + infos + carte)
├── page-recettes.php          ← Page Recettes (cartes + modales détaillées)
├── assets/
│   ├── css/
│   │   └── custom.css         ← Design system (tokens, boutons, cartes, animations)
│   ├── js/
│   │   └── main.js            ← JS : menu mobile, filtres, lightbox, modales, formulaire
│   └── img/
│       └── .gitkeep           ← Dossier pour vos images (à remplir)
├── inc/
│   └── template-tags.php      ← Helpers PHP : images, badges, données statiques
└── README.md                  ← Ce fichier
```

## Installation dans WordPress

1. **Copiez** le dossier `marche-de-tino-theme/` dans `wp-content/themes/`
2. **Activez** le thème dans Apparence > Thèmes
3. **Créez les pages** WordPress suivantes (avec le bon Template) :
   - « Accueil » → Template : *Page d'accueil* (ou définir comme page d'accueil statique)
   - « Produits » → Template : *Produits* — Slug : `produits`
   - « À propos » → Template : *À propos* — Slug : `a-propos`
   - « Galerie » → Template : *Galerie* — Slug : `galerie`
   - « Actualités » → Template : *Actualités* — Slug : `actualites`
   - « Contact » → Template : *Contact* — Slug : `contact`
   - « Recettes » → Template : *Recettes* — Slug : `recettes`
4. Dans **Réglages > Lecture**, définir la page d'accueil statique sur « Accueil ».

## Personnalisation

### Images
Toutes les images utilisent la fonction `mdt_image()` dans `inc/template-tags.php`.
- Si le paramètre `$src` est vide → un placeholder coloré est affiché
- Remplacez les `''` (chaînes vides) par les chemins de vos vraies images
- Ou utilisez les images à la une WordPress (post thumbnails)

### Informations de la boutique
Modifiez la fonction `mdt_store_info()` dans `functions.php` :
- Adresse, téléphone, email, liens réseaux sociaux
- Horaires d'ouverture
- URL d'intégration Google Maps

### Données (Produits, Actualités, Recettes, Galerie)
Les données sont dans `inc/template-tags.php` sous forme de tableaux PHP :
- `mdt_get_products()` — Remplacez par des Custom Post Types ou ACF
- `mdt_get_news()` — Remplacez par des articles WordPress
- `mdt_get_gallery()` — Remplacez par la galerie WordPress native
- `mdt_get_recipes()` — Remplacez par un CPT "Recettes"

### Formulaire de contact
Le formulaire utilise actuellement un mock JS. Pour la production :
- Installez **Contact Form 7** ou **WPForms**
- Remplacez le `<form>` dans `page-contact.php` par le shortcode du plugin

### Tailwind CSS
Le thème utilise **Tailwind CDN** (mode développement).
Pour la production, configurez un build local :
1. `npm init -y && npm install tailwindcss`
2. Utilisez `tailwind.config.js` fourni
3. Compilez vers `assets/css/tailwind-output.css`
4. Mettez à jour `functions.php` pour charger le fichier compilé

## Design System
- **Couleurs** : Orange (primaire) / Vert (secondaire) / Noir (accent)
- **Typographies** : Playfair Display (titres) + Work Sans (corps)
- **Tokens CSS** : Définis dans `assets/css/custom.css` (variables CSS)
- **Icônes** : Lucide Icons (CDN)

## Compatibilité
- HTML5 sémantique (<header>, <nav>, <main>, <section>, <article>, <footer>)
- Responsive (mobile-first avec Tailwind)
- Accessible (aria-labels, rôles ARIA, navigation clavier)
