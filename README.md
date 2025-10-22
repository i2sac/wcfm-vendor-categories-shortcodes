# WCFM Vendor Categories Shortcodes

Plugin WordPress qui génère des shortcodes pour lister les vendeurs par catégories basé sur les custom fields WCFM.

[![Version](https://img.shields.io/badge/version-2.1.0-blue.svg)](CHANGELOG.md)
[![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-blue.svg)](https://wordpress.org/)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-3.0%2B-purple.svg)](https://woocommerce.com/)

---

## 📋 Table des Matières

- [Description](#-description)
- [Prérequis](#-prérequis)
- [Installation](#-installation)
- [Configuration](#%EF%B8%8F-configuration)
- [Utilisation des Shortcodes](#-utilisation-des-shortcodes)
- [Personnalisation des Styles](#-personnalisation-des-styles)
- [Mode Carousel](#-mode-carousel)
- [Tests et Validation](#-tests-et-validation)
- [Dépannage](#-dépannage)
- [Support](#-support)

---

## 📖 Description

Ce plugin vous permet de créer des listes de vendeurs organisées par catégories en utilisant les custom fields multiselect de WCFM Membership. Il génère deux shortcodes principaux pour afficher les catégories et les boutiques filtrées par catégorie.

### ✨ Fonctionnalités Principales

- 🏷️ Liste des catégories de vendeurs avec compteur
- 🛒 Affichage des boutiques filtrées par catégorie
- 🎨 Personnalisation complète des styles (18 options)
- 🎠 Mode carousel avec Swiper.js
- 📱 Responsive (mobile, tablet, desktop)
- ⚙️ Interface d'administration intuitive avec onglets
- 🔗 URLs personnalisables (`/vendor-category/{slug}/`)
- 🎯 Tri flexible (nom, compteur, aléatoire)
- 🔄 Toggle activation/désactivation

---

## 🔧 Prérequis

- **WordPress** 5.0 ou supérieur
- **WooCommerce** 3.0 ou supérieur
- **WCFM** - WooCommerce Frontend Manager
- **WCFM Marketplace** - WooCommerce Multivendor Marketplace
- **WCFM Membership** - WooCommerce Multivendor Membership

---

## 📥 Installation

### Méthode 1 : Installation Manuelle

1. Téléchargez le dossier du plugin
2. Uploadez-le dans `/wp-content/plugins/wcfm-vendor-categories-shortcodes/`
3. Allez dans `Extensions` > `Extensions installées`
4. Activez `WCFM Vendor Categories Shortcodes`
5. Un nouveau menu `WCFM Categories` apparaît dans la sidebar

### Méthode 2 : Via l'admin WordPress

1. Allez dans `Extensions` > `Ajouter`
2. Cliquez sur `Téléverser une extension`
3. Sélectionnez le fichier ZIP du plugin
4. Cliquez sur `Installer maintenant`
5. Activez le plugin

### Vérification de l'Installation

Après activation, vous devriez voir :

- ✅ Menu `WCFM Categories` dans la sidebar (icône tag)
- ✅ Liens rapides `Réglages` et `Documentation` sur la page des extensions
- ✅ Aucune erreur PHP

---

## ⚙️ Configuration

### Accès aux Réglages

Allez dans **WCFM Categories** dans le menu WordPress. L'interface est organisée en 3 onglets :

#### 📌 Onglet 1 : Configuration

1. **Toggle d'activation** : Activer/désactiver le plugin sans le désinstaller
2. **Nom du custom field** : Sélectionnez le custom field WCFM qui contient les catégories
   - Le plugin détecte automatiquement tous les custom fields disponibles
   - Par défaut : `categories-de-produits-et-services`
3. **Base slug des URLs** : Définissez le préfixe des URLs de catégories
   - Par défaut : `vendor-category`
   - Exemple : `/vendor-category/electronics/`

#### 📝 Onglet 2 : Shortcodes

Documentation complète des deux shortcodes avec :

- Code à copier (bouton de copie)
- Tableau des paramètres disponibles
- Exemples d'utilisation

#### 🎨 Onglet 3 : Styles

Personnalisation visuelle complète avec 18 options réparties en 2 sections :

- Styles de la grille des catégories (8 options)
- Styles des cards boutiques (9 options)

### Configuration du Custom Field WCFM

Assurez-vous que votre custom field multiselect est configuré dans :

**WCFM > Membership Settings > Registration Form Custom Fields**

Le custom field doit être de type **Multiselect** avec des options comme :

- Electronics
- Clothing
- Food & Beverage
- etc.

---

## 🚀 Utilisation des Shortcodes

### Shortcode 1 : Liste des Catégories

```php
[wcfm_categories_list]
```

Affiche une grille de toutes les catégories de vendeurs. Chaque catégorie est cliquable et redirige vers `/vendor-category/{slug}/`.

#### Paramètres Disponibles

| Paramètre    | Valeurs                   | Défaut  | Description                     |
| ------------ | ------------------------- | ------- | ------------------------------- |
| `display`    | `grid` ou `carousel`      | `grid`  | Mode d'affichage                |
| `show_count` | `true` ou `false`         | `true`  | Afficher le nombre de boutiques |
| `show_empty` | `true` ou `false`         | `false` | Afficher les catégories vides   |
| `limit`      | nombre ou `-1`            | `-1`    | Nombre maximum de catégories    |
| `orderby`    | `name`, `count`, `random` | `name`  | Critère de tri                  |
| `order`      | `ASC` ou `DESC`           | `ASC`   | Ordre de tri                    |

#### Exemples d'Utilisation

```php
// Affichage par défaut en grille
[wcfm_categories_list]

// Mode carousel avec limite de 10
[wcfm_categories_list display="carousel" limit="10"]

// Tri par nombre de boutiques (décroissant)
[wcfm_categories_list orderby="count" order="DESC"]

// Catégories aléatoires sans compteur
[wcfm_categories_list orderby="random" show_count="false"]

// Afficher aussi les catégories vides
[wcfm_categories_list show_empty="true"]
```

### Shortcode 2 : Boutiques par Catégorie

```php
[wcfm_category_stores]
```

Détecte automatiquement la catégorie dans l'URL et affiche les boutiques correspondantes.

#### Comportement Automatique

| URL                             | Résultat                            |
| ------------------------------- | ----------------------------------- |
| `/vendor-category/`             | Redirige vers `/vendors`            |
| `/vendor-category/electronics/` | Affiche les boutiques "Electronics" |
| `/vendor-category/inexistant/`  | Page 404                            |

#### Mise en Place

1. **Créez une page WordPress** avec le slug `/vendor-category/`
2. **Ajoutez le shortcode** `[wcfm_category_stores]` dans le contenu
3. **Publiez la page**

Le plugin crée automatiquement un template pour cette page. Les liens du shortcode `[wcfm_categories_list]` redirigeront vers cette page avec la catégorie appropriée.

**⚠️ Note** : Le filtrage est **sensible à la casse**. "Electronics" ≠ "electronics".

---

## 🎨 Personnalisation des Styles

### Interface d'Administration

Allez dans **WCFM Categories > Styles** pour personnaliser tous les aspects visuels.

#### Section 1 : Styles de la Grille des Catégories

| Option               | Description               | Défaut      |
| -------------------- | ------------------------- | ----------- |
| Couleur de fond      | Fond des cards catégories | `#ffffff`   |
| Couleur du texte     | Texte des catégories      | `#1a1a1a`   |
| Couleur au survol    | Couleur lors du hover     | `#2196f3`   |
| Couleur des bordures | Bordure des cards         | `#e8eaed`   |
| Fond du badge        | Badge compteur            | `#667eea`   |
| Padding              | Espacement interne        | `32px 24px` |
| Espacement           | Gap entre les cards       | `24px`      |
| Arrondi bordures     | Border radius             | `12px`      |

#### Section 2 : Styles des Cards Boutiques

| Option               | Description               | Défaut    |
| -------------------- | ------------------------- | --------- |
| Couleur de fond      | Fond des cards boutiques  | `#ffffff` |
| Couleur des bordures | Bordure des cards         | `#e8eaed` |
| Fond bouton          | Bouton "Voir la boutique" | `#667eea` |
| Texte bouton         | Texte du bouton           | `#ffffff` |
| Couleur titre        | Titre de la boutique      | `#1a1a1a` |
| Couleur texte        | Texte descriptif          | `#666666` |
| Padding              | Espacement interne        | `24px`    |
| Espacement           | Gap entre les cards       | `24px`    |
| Arrondi bordures     | Border radius             | `12px`    |

### Color Pickers

Les champs de couleur utilisent le **WordPress Color Picker** :

- Cliquez sur le champ pour ouvrir le sélecteur
- Choisissez une couleur visuellement
- Ou entrez un code hexadécimal (#ff0000)

### Réinitialisation

Utilisez le bouton **"Réinitialiser aux valeurs par défaut"** pour revenir aux styles originaux.

### Classes CSS Principales

Si vous souhaitez ajouter du CSS personnalisé dans votre thème :

```css
/* Catégories */
.wcfm-categories-list {
} /* Container principal */
.wcfm-categories-grid {
} /* Grille des catégories */
.wcfm-category-card {
} /* Card individuelle */
.wcfm-category-name {
} /* Nom de la catégorie */
.wcfm-category-count {
} /* Badge compteur */

/* Boutiques */
.wcfm-category-archive {
} /* Container archive */
.wcfm-stores-grid {
} /* Grille des boutiques */
.wcfm-store-card {
} /* Card boutique */
.wcfm-store-header {
} /* En-tête avec logo */
.wcfm-store-info {
} /* Informations */
```

---

## 🎠 Mode Carousel

Le plugin inclut un carousel professionnel avec **Swiper.js 11.0.0**.

### Activation

```php
[wcfm_categories_list display="carousel"]
```

### Fonctionnalités du Carousel

- ✅ **Navigation** : Flèches prev/next stylisées
- ✅ **Pagination** : Bullets dynamiques cliquables
- ✅ **Autoplay** : Défilement automatique (5 secondes)
- ✅ **Pause au survol** : Le carousel se met en pause
- ✅ **Loop infini** : Défilement continu
- ✅ **Keyboard** : Navigation avec flèches clavier
- ✅ **Mousewheel** : Défilement à la molette
- ✅ **Grab cursor** : Curseur de drag
- ✅ **Lazy loading** : Chargement optimisé des images

### Responsive

Le carousel s'adapte automatiquement à la taille de l'écran :

| Écran   | Largeur | Slides Visibles | Espacement |
| ------- | ------- | --------------- | ---------- |
| Mobile  | 320px   | 1               | 15px       |
| Tablet  | 640px   | 2               | 20px       |
| Desktop | 1024px  | 3               | 24px       |
| Large   | 1280px+ | 4               | 24px       |

### Personnalisation Avancée

Le fichier `assets/js/carousel.js` contient la configuration complète. Vous pouvez modifier :

```javascript
autoplay: {
    delay: 5000,              // Délai en millisecondes
    disableOnInteraction: false,
    pauseOnMouseEnter: true,
},
speed: 600,                   // Vitesse de transition
loop: true,                   // Loop infini
```

---

## 🧪 Tests et Validation

### Test Rapide

1. **Activer le plugin** sans erreur
2. **Créer une page** avec `[wcfm_categories_list]`
3. **Vérifier l'affichage** des catégories
4. **Cliquer sur une catégorie** → Redirection vers `/vendor-category/{slug}/`
5. **Vérifier l'affichage** des boutiques filtrées

### Test du Carousel

1. Utilisez `[wcfm_categories_list display="carousel"]`
2. Vérifiez :
   - ✅ Flèches de navigation visibles et fonctionnelles
   - ✅ Pagination cliquable
   - ✅ Autoplay démarre automatiquement
   - ✅ Pause au survol de la souris
   - ✅ Navigation au clavier (flèches ← →)

### Test du Responsive

Ouvrez DevTools (F12) et testez différentes largeurs :

- **320px** : 1 slide visible
- **640px** : 2 slides visibles
- **1024px** : 3 slides visibles
- **1280px+** : 4 slides visibles

### Console JavaScript

Ouvrez la console (F12 > Console) et vérifiez :

- ✅ Message : `"Carousel WCFM initialisé : wcfm-carousel-xxxxx"`
- ✅ Aucune erreur rouge
- ✅ Swiper.js chargé sans erreur

### Vérification des Ressources

Dans DevTools > Network, vérifiez le chargement :

| Fichier                 | Statut | Source        |
| ----------------------- | ------ | ------------- |
| `swiper-bundle.min.css` | 200    | CDN jsdelivr  |
| `swiper-bundle.min.js`  | 200    | CDN jsdelivr  |
| `carousel.js`           | 200    | Plugin assets |
| `styles.css`            | 200    | Plugin assets |

---

## 🐛 Dépannage

### Problème : Plugin ne s'active pas

**Symptôme** : Erreur fatale lors de l'activation

**Solutions** :

1. Vérifier que tous les prérequis sont installés (WCFM, WCFM Marketplace, WCFM Membership)
2. Vérifier les versions (WordPress 5.0+, WooCommerce 3.0+)
3. Consulter les logs PHP dans `/wp-content/debug.log`

### Problème : Carousel ne fonctionne pas

**Symptôme** : Pas de flèches, pas de pagination, slides empilés

**Solutions** :

1. **Vérifier Swiper.js** : Ouvrir DevTools > Network, chercher `swiper-bundle.min.js` (statut 200)
2. **Vérifier la console** : F12 > Console, chercher des erreurs JavaScript
3. **Vider le cache** : Navigateur (Ctrl+Shift+R) et WordPress (si plugin de cache)
4. **Tester en mode incognito** : Pour éliminer les extensions de navigateur

### Problème : Styles personnalisés non appliqués

**Symptôme** : Les couleurs restent par défaut malgré les modifications

**Solutions** :

1. **Enregistrer les modifications** : Cliquer sur "Enregistrer les modifications" dans l'onglet Styles
2. **Vider les caches** :
   - Cache WordPress (si plugin de cache actif)
   - Cache navigateur (Ctrl+Shift+R)
3. **Vérifier le CSS inline** :
   - Inspecter la page (F12 > Elements)
   - Chercher `<style id="wcfm-vendor-categories-inline-css">`
   - Vérifier que les couleurs sont présentes avec `!important`
4. **Désactiver l'optimisation CSS** : Temporairement désactiver les plugins d'optimisation (WP Rocket, Autoptimize, etc.)

### Problème : Fond noir sur les boutiques

**Symptôme** : Les cards de boutiques ont un fond noir au lieu de blanc

**Solutions** :

1. Aller dans `WCFM Categories > Styles`
2. Section "Boutiques", champ "Couleur de fond"
3. S'assurer que la valeur est `#ffffff`
4. Enregistrer et vider le cache

### Problème : Catégories vides affichées

**Symptôme** : Des catégories sans boutiques apparaissent

**Solutions** :
Utilisez `show_empty="false"` dans le shortcode :

```php
[wcfm_categories_list show_empty="false"]
```

### Problème : URLs 404

**Symptôme** : `/vendor-category/{slug}/` retourne une erreur 404

**Solutions** :

1. Allez dans `Réglages > Permaliens`
2. Cliquez sur "Enregistrer les modifications" (sans rien changer)
3. Cela régénère les règles de réécriture

### Problème : Responsive ne fonctionne pas

**Symptôme** : Même nombre de slides sur tous les écrans

**Solutions** :

1. Vérifier que `carousel.js` est chargé
2. Vérifier la console pour erreurs JavaScript
3. Tester en mode incognito
4. Vérifier qu'il n'y a pas de CSS conflictuel du thème

---

## 🔍 Débogage Avancé

### Activer le Mode Debug WordPress

Ajoutez dans `wp-config.php` :

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

Les erreurs seront enregistrées dans `/wp-content/debug.log`.

### Inspecter le CSS Généré

1. Ouvrir DevTools (F12)
2. Aller dans Elements
3. Chercher `<style id="wcfm-vendor-categories-inline-css">`
4. Vérifier que toutes les propriétés ont `!important`

### Tester avec le Thème par Défaut

1. Aller dans `Apparence > Thèmes`
2. Activer `Twenty Twenty-Four`
3. Tester le plugin
4. Si ça fonctionne → Problème de compatibilité avec votre thème

---

## 📞 Support

### Documentation

- **CHANGELOG.md** : Historique des versions et changements
- **Ce README.md** : Documentation complète

### En Cas de Problème

1. Consulter la section [Dépannage](#-dépannage)
2. Vérifier la console JavaScript (F12)
3. Tester avec le thème par défaut (Twenty Twenty-Four)
4. Désactiver les plugins de cache
5. Consulter les logs PHP (`/wp-content/debug.log`)

### Contribution

Pour signaler un bug ou proposer une amélioration, créez une issue sur le dépôt GitHub.

---

## 📊 Informations Techniques

### Structure du Plugin

```
wcfm-vendor-categories-shortcodes/
├── wcfm-vendor-categories-shortcodes.php  # Fichier principal
├── README.md                              # Documentation
├── CHANGELOG.md                           # Historique des versions
├── assets/
│   ├── css/
│   │   ├── styles.css                    # Styles frontend
│   │   └── admin-styles.css              # Styles admin
│   └── js/
│       ├── admin-scripts.js              # Scripts admin
│       └── carousel.js                   # Initialisation Swiper
├── templates/
│   └── vendor-category-archive.php       # Template auto-chargé
└── languages/                             # Traductions (à venir)
```

### Hooks et Filtres

Le plugin utilise les hooks WordPress standard :

- `init` : Enregistrement des routes
- `admin_menu` : Ajout du menu
- `admin_enqueue_scripts` : Chargement des assets admin
- `wp_enqueue_scripts` : Chargement des assets frontend
- `template_include` : Template personnalisé
- `plugin_action_links_*` : Liens rapides

### Dépendances Externes

- **Swiper.js 11.0.0** : Chargé depuis CDN jsdelivr
  - CSS : `https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css`
  - JS : `https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js`

### Compatibilité

- **WordPress** : 5.0 - 6.3+
- **WooCommerce** : 3.0 - 8.0+
- **PHP** : 7.2+
- **Navigateurs** : Chrome, Firefox, Safari, Edge (dernières versions)

---

## 📜 Licence

Ce plugin est fourni "tel quel" sans garantie d'aucune sorte.

---

## 👨‍💻 Auteur

**Louis Isaac DIOUF**

- GitHub : [@i2sac](https://github.com/i2sac)

---

## 🎉 Conclusion

Le plugin **WCFM Vendor Categories Shortcodes v2.1.0** offre une solution complète et personnalisable pour organiser vos vendeurs par catégories avec :

- ✅ Interface d'administration moderne et intuitive
- ✅ 18 options de personnalisation visuelle
- ✅ Carousel professionnel avec Swiper.js
- ✅ Responsive mobile/tablet/desktop
- ✅ Documentation complète

**Bon usage ! 🚀**
