# Menu Conditionnel - Guide d'utilisation

## Vue d'ensemble

Le shortcode `[wcfm_conditional_menu_link]` vous permet d'afficher un lien dynamique dans votre menu WordPress qui change selon le statut de l'utilisateur.

## Comportement

- **Utilisateur non connecté** : Affiche le lien vers l'inscription vendeur (ex: "Devenir vendeur")
- **Vendeur connecté** (rôle `wcfm_vendor`) : Affiche le lien vers le tableau de bord (ex: "Mon tableau de bord")

## Installation

### Prérequis
- Plugin **"Shortcode in Menus"** installé et activé
- Accès à l'administration WordPress

### Configuration

1. **Configurer les paramètres**
   - Allez dans : `WordPress Admin` > `Vendor Categories` > `Menu conditionnel`
   - Configurez les textes et URLs pour :
     - Les visiteurs non connectés
     - Les vendeurs connectés (Store Vendor)
   - Cliquez sur "Enregistrer les modifications"

2. **Ajouter au menu**
   - Allez dans : `Apparence` > `Menus`
   - Dans la colonne de gauche, cherchez "Shortcode"
   - Ajoutez un élément "Shortcode" à votre menu
   - Dans le champ du shortcode, copiez : `[wcfm_conditional_menu_link]`
   - Donnez-lui un titre (peut être vide, le shortcode gère l'affichage)
   - Sauvegardez votre menu

## Paramètres par défaut

| Paramètre | Visiteur | Vendeur |
|-----------|----------|---------|
| **Texte** | "Devenir vendeur" | "Mon tableau de bord" |
| **URL** | `/register/` | `/my-account/` |

## Personnalisation

Vous pouvez modifier ces valeurs dans l'interface d'administration pour les adapter à votre site :

- **URL d'inscription** : Changez `/register/` par votre page d'inscription personnalisée
- **URL tableau de bord** : Changez `/my-account/` par votre page personnalisée
- **Textes** : Adaptez les textes selon votre langue ou préférence

## Exemples de personnalisation

### Exemple 1 : Redirection vers une page personnalisée
```
Texte visiteur : "Rejoignez-nous"
URL visiteur : "/devenir-partenaire/"

Texte vendeur : "Ma boutique"
URL vendeur : "/dashboard-vendeur/"
```

### Exemple 2 : En anglais
```
Texte visiteur : "Become a seller"
URL visiteur : "/vendor-registration/"

Texte vendeur : "My Dashboard"
URL vendeur : "/vendor-dashboard/"
```

## Classes CSS

Le shortcode ajoute automatiquement des classes CSS pour le styling :

- `.wcfm-conditional-menu-link` : Classe commune
- `.wcfm-guest-link` : Quand l'utilisateur n'est pas connecté
- `.wcfm-vendor-link` : Quand l'utilisateur est un vendeur connecté

### Exemple de style personnalisé
```css
.wcfm-conditional-menu-link {
    padding: 10px 20px;
    border-radius: 5px;
}

.wcfm-guest-link {
    background-color: #007cba;
    color: white;
}

.wcfm-vendor-link {
    background-color: #46b450;
    color: white;
}
```

## Dépannage

### Le shortcode ne s'affiche pas
- Vérifiez que le plugin "Shortcode in Menus" est bien installé et activé
- Vérifiez que vous avez bien copié `[wcfm_conditional_menu_link]` (sans espaces)

### Le lien ne change pas pour les vendeurs
- Vérifiez que l'utilisateur a bien le rôle `wcfm_vendor` (Store Vendor)
- Videz le cache du site si vous utilisez un plugin de cache

### Les URLs ne fonctionnent pas
- Vérifiez que les URLs configurées existent bien sur votre site
- Utilisez des URLs relatives (ex: `/register/`) ou absolues (ex: `https://monsite.com/register/`)

## Support

Pour toute question ou problème, consultez la documentation complète du plugin ou créez une issue sur GitHub.
