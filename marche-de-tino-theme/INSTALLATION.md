# 📋 Notes d'installation - Le Marché de Tino

## ✅ Ce qui est terminé

### Structure du thème
- ✅ Tous les templates PHP créés (7 pages)
- ✅ CSS pur modulaire (4 fichiers)
- ✅ JavaScript vanilla avec toutes les fonctionnalités
- ✅ Architecture WordPress complète
- ✅ README.md détaillé

### Fonctionnalités JavaScript
- ✅ Menu mobile responsive
- ✅ Galerie avec lightbox
- ✅ Filtres de galerie
- ✅ Animations au scroll
- ✅ Navigation clavier (lightbox)
- ✅ Validation de formulaire
- ✅ Toast notifications
- ✅ Sticky navbar

### Tests effectués
- ✅ Navigation desktop/mobile
- ✅ Menu burger fonctionnel
- ✅ Filtres de galerie opérationnels
- ✅ Responsive design vérifié
- ✅ Syntaxe JavaScript validée

## ⚠️ Points à finaliser

### 1. Images (IMPORTANT)
Les images utilisent actuellement des placeholders `placehold.co` qui ne chargent pas en local.

**À faire :**
- Ajouter de vraies images dans `/assets/img/`
- OU utiliser les "Images à la une" WordPress
- OU modifier `inc/template-tags.php` pour pointer vers vos images

### 2. Screenshot du thème
WordPress utilise `screenshot.png` (1200x900px) pour l'aperçu du thème.

**À faire :**
```bash
# Créer un screenshot de votre thème
# Dimensions : 1200 x 900 pixels
# Nom : screenshot.png
# Emplacement : /app/marche-de-tino-theme/
```

### 3. Données dynamiques (optionnel)
Les données (produits, actualités, etc.) sont actuellement statiques dans `inc/template-tags.php`.

**Pour rendre dynamique :**
- Créer des Custom Post Types (Produits, Actualités, Recettes)
- Utiliser Advanced Custom Fields (ACF) pour les champs personnalisés
- Modifier les fonctions `mdt_get_*()` pour récupérer depuis la base de données

## 🚀 Installation dans WordPress

### Étape 1 : Copier le thème
```bash
cp -r /app/marche-de-tino-theme /chemin/vers/wordpress/wp-content/themes/
```

### Étape 2 : Activer le thème
1. Connexion à l'admin WordPress
2. **Apparence → Thèmes**
3. Activer **"Le Marché de Tino"**

### Étape 3 : Créer les pages
Créez ces 7 pages et assignez-leur les bons templates :

| Page       | Slug        | Template          |
|------------|-------------|-------------------|
| Accueil    | (frontpage) | Page d'accueil    |
| Produits   | produits    | Produits          |
| À propos   | a-propos    | À propos          |
| Galerie    | galerie     | Galerie           |
| Actualités | actualites  | Actualités        |
| Recettes   | recettes    | Recettes          |
| Contact    | contact     | Contact           |

### Étape 4 : Configuration
1. **Réglages → Lecture** : Définir "Accueil" comme page d'accueil statique
2. **Apparence → Menus** : Créer le menu principal avec toutes les pages

## 🎨 Personnalisation rapide

### Couleurs
Fichier : `/assets/css/global.css`

```css
:root {
  --primary: hsl(30, 70%, 50%);     /* Orange principal → modifier ici */
  --secondary: hsl(140, 65%, 45%);  /* Vert → modifier ici */
  /* ... */
}
```

### Informations du magasin
Fichier : `/functions.php` → fonction `mdt_store_info()`

Modifiez :
- Adresse
- Téléphone
- Email
- Réseaux sociaux
- Horaires

## 📞 Informations de contact du magasin

Actuellement configuré avec :
- **Adresse** : 13, rue Christophe-Colomb, Trélazé 49800
- **Téléphone** : 02 41 XX XX XX (à compléter)
- **Email** : contact@marchedetino.fr
- **WhatsApp** : +33 6 XX XX XX XX (à compléter)

**À mettre à jour dans** : `/functions.php` ligne 45-62

## 🧪 Test standalone (sans WordPress)

Pour tester le thème avant l'installation WordPress :

```bash
cd /app/marche-de-tino-theme
php -S localhost:8088
# Ouvrir http://localhost:8088/preview.php
```

## ✨ Fonctionnalités avancées (optionnel)

### WooCommerce
Si vous souhaitez vendre en ligne, le thème peut être étendu pour supporter WooCommerce.

### Formulaire de contact
Le formulaire dans `page-contact.php` est actuellement en HTML statique.
Pour le rendre fonctionnel : installer **Contact Form 7** ou **WPForms**.

### Multilingue
Pour un site multilingue : installer **WPML** ou **Polylang**.

## 🐛 Résolution de problèmes

### Les icônes ne s'affichent pas
- Vérifier que le CDN Lucide est accessible
- Console du navigateur : F12 → onglet Console

### Les images ne s'affichent pas
- Normal en standalone (placeholders)
- Dans WordPress : ajouter les "Images à la une"

### Le menu mobile ne s'ouvre pas
- Vérifier que `/assets/js/main.js` est chargé
- Console : vérifier les erreurs JS

## 📦 Contenu du thème

```
marche-de-tino-theme/
├── 📄 README.md              ← Documentation complète
├── 📄 INSTALLATION.md        ← Ce fichier
├── 📄 style.css              ← Métadonnées WordPress
├── 📄 functions.php          ← Configuration du thème
├── 📄 header.php             ← En-tête
├── 📄 footer.php             ← Pied de page
├── 📄 index.php              ← Template par défaut
├── 📄 front-page.php         ← Page d'accueil
├── 📄 page-*.php             ← Templates de pages (x6)
├── 📄 preview.php            ← Prévisualisation standalone
├── 📁 assets/
│   ├── 📁 css/               ← 4 fichiers CSS modulaires
│   ├── 📁 js/                ← main.js (toutes les fonctionnalités)
│   └── 📁 img/               ← À remplir avec vos images
└── 📁 inc/
    └── 📄 template-tags.php  ← Helpers et données statiques
```

## 🎯 Prochaines étapes recommandées

1. **Images** : Remplacer tous les placeholders
2. **Screenshot** : Créer `screenshot.png`
3. **Coordonnées** : Mettre à jour téléphone et WhatsApp dans `functions.php`
4. **Installation WordPress** : Suivre les étapes ci-dessus
5. **Test complet** : Tester toutes les pages
6. **SEO** : Installer Yoast SEO ou Rank Math

---

**Le thème est prêt à être installé et utilisé ! 🎉**

Pour toute question, consultez le `README.md` ou contactez le développeur.
