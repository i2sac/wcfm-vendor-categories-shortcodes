# Changelog

Tous les changements notables de ce projet seront documentés dans ce fichier.

## [2.2.0] - 2025-11-04

### ✨ Nouvelles fonctionnalités

#### Shortcode de menu conditionnel
- **Nouveau shortcode** : `[wcfm_conditional_menu_link]`
  - Affiche un lien différent selon le statut de l'utilisateur
  - Pour les visiteurs non connectés : lien vers l'inscription vendeur
  - Pour les vendeurs connectés (Store Vendor) : lien vers leur tableau de bord
  - Compatible avec le plugin "Shortcode in Menus"
  
#### Nouvelle section d'administration
- **Nouvel onglet "Menu conditionnel"** dans la page de configuration du plugin
- Configuration des textes et URLs pour :
  - Les visiteurs non connectés (texte par défaut : "Devenir vendeur", URL : `/register/`)
  - Les vendeurs connectés (texte par défaut : "Mon tableau de bord", URL : `/my-account/`)
- Interface intuitive avec instructions d'utilisation
- Détection automatique du rôle `wcfm_vendor`

### 📖 Documentation
- Instructions complètes dans l'interface d'administration
- Guide d'utilisation avec le plugin "Shortcode in Menus"
- Exemples de configuration

## [2.1.2] - 2024-12-XX

### 🎨 Refonte de l'affichage des boutiques et corrections multiples

#### Ajouté
- **Paramètre `columns`** :
  - Nouveau paramètre pour `[wcfm_categories_list]`
  - Contrôle le nombre de colonnes (1 à 6)
  - Valeur par défaut : 4
  - Fonctionne avec `display="grid"` et `display="carousel"`
  - Exemples : `[wcfm_categories_list columns="3"]` ou `[wcfm_categories_list display="carousel" columns="5"]`

- **Logo et bannière des boutiques** :
  - Utilisation des fonctions natives WCFM
  - `wcfm_get_vendor_store_logo_by_vendor()` pour le logo
  - `wcfmmp_get_store()->get_list_banner()` pour la bannière (listes)
  - Le logo provient de `wcfmmp_profile_settings['gravatar']`
  - La bannière provient de `wcfmmp_profile_settings['banner']`
  - Utilisation du logo comme avatar (au lieu de l'avatar utilisateur)
  - Utilisation de la bannière comme fond de carte
  - Support de la bannière par défaut WCFM (`store_list_default_banner`)

- **Filtrage des boutiques actives** :
  - Vérification du rôle `wcfm_vendor` (Store Vendor)
  - Les boutiques dont le rôle passe à "Client" sont automatiquement exclues
  - Requête SQL optimisée avec filtre sur `wp_capabilities`
  - Vérification via `wcfm_is_vendor()` dans `get_vendor_info()`
  - Exclusion des boutiques désactivées (`_disable_vendor`)
  - Exclusion des boutiques hors ligne (`_wcfm_store_offline`)

#### Modifié
- **Récupération des données boutiques** :
  - Utilisation des fonctions natives WCFM au lieu de `get_user_meta()` direct
  - Plus robuste et compatible avec toutes les configurations WCFM
  - Support des logos et bannières par défaut définis dans WCFM
  - Utilisation de `get_list_banner()` au lieu de `get_banner()` pour les listes

- **Structure HTML du shortcode** :
  - Suppression du `<div class="">` vide en mode grid
  - Mode grid : 2 niveaux de divs (`.wcfm-categories-list` > `.wcfm-categories-grid`)
  - Mode carousel : 3 niveaux de divs (`.wcfm-categories-list` > `.swiper` > `.swiper-wrapper`)
  - Ajout conditionnel du wrapper `swiper-wrapper` uniquement pour le carousel

- **CSS Grid dynamique** :
  - Nombre de colonnes contrôlé par l'attribut `data-columns`
  - Classes CSS spécifiques pour 1 à 6 colonnes
  - Responsive : Réduction progressive sur tablette/mobile
  - Force l'affichage en grille avec `!important`

- **Carousel Swiper** :
  - Utilise le paramètre `columns` pour définir `slidesPerView`
  - Adapte automatiquement les breakpoints selon le nombre de colonnes
  - Désactive le loop si pas assez de slides
  - Navigation et pagination corrigées avec sélecteurs ID uniques

- **Design des cartes de boutiques** :
  - Tous les éléments sont maintenant centrés
  - Structure redessinée avec `wcfm-vendor-card-content`
  - Bannière en arrière-plan avec gradient overlay
  - Logo circulaire de 100px avec bordure blanche
  - Nom de la boutique en gras (700, 20px)
  - Description et localisation centrées
  - Bouton "Visiter la boutique" en gradient violet

#### Amélioré
- **Filtrage des boutiques actives** :
  - Vérification de `_disable_vendor` dans `get_vendor_info()`
  - Exclusion automatique des vendeurs désactivés
  - Requête SQL optimisée avec LEFT JOIN
  - Filtrage au niveau de la récupération des données

- **Responsive design** :
  - Grid : 6/5/4 colonnes → 3 sur tablette → 1 sur mobile
  - Grid : 3/2 colonnes → 2 sur tablette → 1 sur mobile
  - Carousel : Adapté automatiquement selon le nombre de colonnes
  - Adaptation des cartes sur mobile (280px min-height)
  - Logo réduit à 80px sur tablette, 70px sur mobile
  - Padding et espacement ajustés par breakpoint
  - Bouton réduit sur mobile (10px padding, 13px font)

- **Documentation** :
  - Ajout du paramètre `columns` dans la page d'administration
  - 3 nouveaux exemples d'utilisation
  - Explication du comportement responsive

#### Corrigé
- **Grid layout** : N'affichait qu'une seule colonne à cause d'un `<div class="">` vide dans la structure HTML
- **Carousel** : Boutons de navigation ne fonctionnaient pas (sélecteurs CSS corrigés)
- **Carousel** : N'affichait qu'une slide par page (breakpoints dynamiques ajoutés)
- **Vendeurs désactivés** : Ne s'affichent plus dans les listes
- **Structure HTML** : Wrapper conditionnel uniquement pour le carousel
- **Logo boutique** : Utilise maintenant le logo WCFM au lieu de l'avatar utilisateur
- **Bannière boutique** : Utilise maintenant la bannière WCFM en fond de carte

---

## [2.1.1] - 2024-12-XX

### 🏷️ Titres de page dynamiques

#### Ajouté
- **Filtres pour les titres de page** :
  - Filtre `document_title_parts` pour WordPress 4.4+
  - Filtre `wp_title` pour compatibilité avec anciens thèmes
  - Méthode `modify_document_title()` pour générer les titres
  - Méthode `modify_wp_title()` pour fallback

#### Modifié
- **Titres des pages de catégories** :
  - Format : `Rayon - {Nom Catégorie} - {Nom du Site}`
  - Exemple : `Rayon - Electronics - Demo SENEKO MARKET`
  - Utilise le label exact de la catégorie depuis WCFM
  - Fallback : Slug formaté si catégorie non trouvée

#### Amélioré
- **SEO** : Titres uniques et descriptifs pour chaque catégorie
- **UX** : Onglets de navigateur plus informatifs
- **Compatibilité** : Fonctionne avec tous les thèmes WordPress

---

## [2.1.0] - 2024-12-XX

### 🎨 Personnalisation complète des styles + Carousel professionnel

#### Ajouté
- **6 nouvelles options de style** :
  - Arrondi des bordures des catégories (`category_border_radius`)
  - Couleur du titre des boutiques (`store_title_color`)
  - Couleur du texte des boutiques (`store_text_color`)
  - Padding des cards boutiques (`store_card_padding`)
  - Espacement entre les cards boutiques (`store_grid_gap`)
  - Arrondi des bordures des boutiques (`store_border_radius`)

- **Carousel Swiper.js** :
  - Implémentation complète de Swiper.js 11.0.0
  - Navigation avec flèches prev/next stylisées
  - Pagination avec bullets dynamiques
  - Autoplay avec pause au survol (5s)
  - Loop infini
  - Navigation au clavier
  - Support de la molette de souris
  - Lazy loading des images
  - Animations fluides (600ms)
  - Grab cursor

- **Responsive Carousel** :
  - Mobile (320px) : 1 slide
  - Tablet (640px) : 2 slides
  - Desktop (1024px) : 3 slides
  - Large (1280px) : 4 slides

- **Génération dynamique de CSS** :
  - Fonction `generate_custom_css()` pour injection inline
  - Utilisation de `!important` pour override du thème
  - Mise à jour automatique lors de la sauvegarde

- **Fichiers** :
  - `assets/js/carousel.js` : Initialisation Swiper

#### Modifié
- **Interface d'administration** :
  - Onglet "Styles" enrichi avec 6 nouveaux champs
  - Organisation améliorée des sections
  - Color pickers pour toutes les nouvelles options

- **Shortcode `[wcfm_categories_list]`** :
  - Ajout du markup Swiper complet (`.swiper`, `.swiper-wrapper`, `.swiper-slide`)
  - ID unique généré pour chaque carousel (`wcfm-carousel-{uniqid}`)
  - Conditional rendering de la navigation et pagination

- **CSS** :
  - Suppression de l'ancien système overflow horizontal
  - Ajout des styles Swiper complets
  - Animations des boutons de navigation
  - Hover effects sur les flèches
  - Bullets de pagination avec animation

- **Enqueue scripts/styles** :
  - Chargement de Swiper CSS/JS depuis CDN
  - Enqueue de `carousel.js` avec dépendance jQuery
  - Injection du CSS personnalisé via `wp_add_inline_style()`

#### Corrigé
- **Styles d'administration non appliqués** : Génération dynamique avec `!important`
- **Fond noir sur les cards boutiques** : Ajout explicite de `background: #ffffff !important`
- **Carousel = simple overflow** : Remplacement par Swiper.js complet
- **Options de style incomplètes** : Ajout de 6 nouvelles options manquantes

### 📦 Dépendances
- **Swiper.js 11.0.0** : Chargé depuis CDN jsdelivr

---

## [2.0.0] - 2025-10-21

### 🎉 Refonte majeure de l'interface d'administration

#### Ajouté
- **Menu dédié** : Le plugin dispose maintenant de sa propre section dans le menu WordPress (icône tag)
- **Interface à onglets** : Navigation moderne avec 3 onglets (Configuration, Shortcodes, Styles)
- **Bouton d'activation/désactivation** : Toggle switch pour activer/désactiver la fonctionnalité sans désinstaller
- **Éditeur de styles visuel** : Personnalisation complète des couleurs et espacements via color pickers
- **Bouton "Copier"** : Copie facile des shortcodes dans le presse-papier
- **Documentation intégrée** : Explications détaillées des paramètres dans l'onglet Shortcodes

#### Nouveaux paramètres du shortcode `[wcfm_categories_list]`
- `display` : Mode d'affichage "grid" (grille) ou "carousel" (défilement horizontal)
- `limit` : Nombre maximum de catégories à afficher
- `orderby` : Tri par "name" (alphabétique), "count" (nombre de boutiques) ou "random" (aléatoire)
- `order` : Ordre "ASC" (croissant) ou "DESC" (décroissant)

#### Styles personnalisables
**Catégories :**
- Couleur de fond des cards
- Couleur du texte
- Couleur au survol
- Couleur des bordures
- Fond du badge compteur
- Padding des cards
- Espacement entre les cards

**Boutiques :**
- Couleur de fond des cards
- Couleur des bordures
- Couleur de fond du bouton
- Couleur du texte du bouton

#### Mode Carousel
- Défilement horizontal fluide
- Scrollbar stylisée avec dégradé
- Responsive sur mobile
- Snap scrolling pour une navigation précise

### Modifié
- Menu déplacé de "Réglages" vers un menu principal dédié
- Interface admin complètement redessinée avec un look moderne
- Toggle switch remplace les checkbox pour l'activation
- Organisation améliorée avec sections et icônes

### UX améliorée
- Liens "Réglages" et "Documentation" ajoutés sur la page liste des plugins
- Accès rapide à la configuration depuis la page des extensions

### Technique
- Ajout de `assets/css/admin-styles.css` pour les styles de l'admin
- Ajout de `assets/js/admin-scripts.js` pour les interactions JavaScript
- Intégration du WordPress Color Picker
- Fonction `sort_categories()` pour le tri flexible
- Fonction `get_default_styles()` pour les valeurs par défaut
- Bouton de réinitialisation des styles

## [1.2.0] - 2025-10-20

### Ajouté
- Nouveau shortcode `[wcfm_category_stores]` pour afficher les boutiques filtrées par catégorie
- Détection automatique de la catégorie via l'URL `/vendor-category/nom-categorie/`
- Redirection automatique vers `/vendors` si aucune catégorie n'est spécifiée
- Gestion d'erreur 404 pour les catégories inexistantes
- Filtrage sensible à la casse pour une meilleure précision
- Documentation enrichie dans la page d'administration pour les deux shortcodes

### Modifié
- Description du plugin mise à jour pour refléter les nouvelles fonctionnalités
- Documentation README.md mise à jour avec des exemples détaillés
- Page d'administration améliorée avec des instructions pour les deux shortcodes

### Technique
- Le système d'archives `/vendor-category/` est maintenant compatible avec le shortcode
- Conservation de la compatibilité avec le système de templates existant

## [1.1.0] - Date précédente

### Ajouté
- Shortcode `[wcfm_categories_list]` pour afficher la liste des catégories
- Paramètres `show_count` et `show_empty` pour personnaliser l'affichage
- Système d'archives dynamiques par catégorie
- Page d'administration de configuration
- Détection automatique des custom fields WCFM
- Gestion des permaliens personnalisés
- Support de l'internationalisation (i18n)

### Technique
- Pattern Singleton pour l'initialisation
- Requêtes SQL optimisées
- Sécurité : nonces, échappement des données, sanitization
