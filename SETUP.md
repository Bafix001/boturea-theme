# 🚀 Guide d'Installation et Configuration

## ✅ Fichiers Créés

Votre thème enfant Astra a été reconstruit avec une nouvelle structure organisée et moderne :

### Structure Générée
```
astra-child/
├── functions.php
├── front-page.php
├── style.css (updated)
├── README.md
├── SETUP.md (ce fichier)
└── assets/
    ├── css/
    │   ├── variables.css
    │   ├── hero.css
    │   ├── showcase.css
    │   ├── bestsellers.css
    │   ├── feature.css
    │   └── reassurance.css
    └── js/
        └── interactions.js
```

## 🔧 Ce qui a changé

### Améliorations
✅ **CSS Organisé par composants** - Plus facile à maintenir
✅ **Variables CSS centralisées** - Modifications globales en un endroit
✅ **Responsive-first** - Tous les breakpoints optimisés (390px → 1400px+)
✅ **JavaScript minimaliste** - Reveal animations + Slider interactions uniquement
✅ **Zéro dépendances externes** - Pure HTML/CSS/JS
✅ **Optimisé Astra** - Pas de conflits theme parent
✅ **Accessibilité améliorée** - ARIA labels, semantic HTML
✅ **Performance** - CSS & JS modulaires, lazy loading images

### Sections Reconstruites
1. **Hero** - Côte à côte texte/images, fully responsive
2. **Showcase** - Slider catégories (Rhino Shield-like)
3. **Bestsellers** - Grille produits WooCommerce
4. **Feature** - Section "Pourquoi Boturea" 2-colonnes
5. **Réassurance** - Trust signals (livraison, paiement, retours)

## 📋 Checklist Installation

- [ ] Vérifier que le thème enfant est activé dans WordPress
- [ ] Vérifier que `front-page.php` est utilisé (page d'accueil)
- [ ] Tester sur mobile (360px, 480px, 640px)
- [ ] Tester sur tablette (768px, 1024px)
- [ ] Vérifier les images (Hero, Showcase, Feature)
- [ ] Tester WooCommerce (produits populaires affichent)
- [ ] Vérifier les animations (Reveal au scroll, Slider)
- [ ] Tester les boutons et CTA
- [ ] Vérifier la console (pas d'erreurs JS)
- [ ] Tester l'accessibilité (Tab, Screen reader)

## 🎨 Personnalisation Rapide

### Changer les couleurs
Éditez `assets/css/variables.css` :
```css
:root {
  --g: #VOTRE_COULEUR;
  --gold: #VOTRE_OR;
  --gray: #VOTRE_GRIS;
}
```

### Ajuster l'espacement
Modifiez les valeurs de spacing :
```css
--space-xl: 32px; /* Augmenter/diminuer */
--space-2xl: 48px;
```

### Changer les breakpoints
Cherchez `@media (max-width: 960px)` dans chaque fichier CSS et ajustez.

### Ajouter des sections
1. Créez `assets/css/ma-section.css`
2. Enregistrez dans `functions.php`
3. Créez le HTML dans `front-page.php`
4. Suivez la même structure responsive

## 🔍 Vérification de la Mise en Ligne

1. **Header/Footer** - Vérifier que le header Astra charge
2. **CSS** - Ouvrir DevTools → Elements → Vérifier les 7 fichiers CSS
3. **JS** - Console → Pas d'erreurs de script
4. **Images** - Vérifier que toutes les images affichent
5. **Performance** - Lighthouse score (viser 80+)

## 📱 Responsive Check

### Desktop (1200px+)
- Hero : Texte à gauche, cartes à droite
- Showcase : Miniatures bas-droite
- Bestsellers : 4 colonnes
- Feature : 2 colonnes
- Réassurance : 5 colonnes (items + dividers)

### Tablette (768px - 960px)
- Hero : Stacké, texte centré
- Showcase : Miniatures centrées bas
- Bestsellers : 2 colonnes
- Feature : 1 colonne
- Réassurance : 3 colonnes

### Mobile (< 768px)
- Tout stacké verticalement
- Textes readapts
- Images fullwidth
- Boutons fullwidth
- Espacement réduit

## 🐛 Troubleshooting

### Images ne s'affichent pas
→ Vérifier URLs dans `front-page.php`
→ Vérifier permissions des images

### Styles ne chargent pas
→ Rafraîchir cache navigateur (Ctrl+F5)
→ Vérifier que `functions.php` charge les CSS

### Slider ne fonctionne pas
→ Vérifier console pour erreurs JS
→ Vérifier que `interactions.js` est chargé

### WooCommerce produits manquent
→ Vérifier que WooCommerce est activé
→ Vérifier qu'il y a 4 produits populaires
→ Vérifier la requête `wc_get_products()`

## 💾 Sauvegarde

Avant modifications, faire une copie de :
- `functions.php`
- `front-page.php`
- Tout fichier `assets/css/`

## 🚀 Prochaines Étapes

1. **Tester complet** - Desktop, tablet, mobile
2. **Optimiser images** - Compresser & redimensionner
3. **Ajouter animations personnalisées** - En `interactions.js`
4. **SEO** - Vérifier meta tags, structured data
5. **Performance** - Minifier CSS/JS en production

## 📞 Notes

- ✅ Tous les fichiers sont prêts à l'emploi
- ✅ Aucune dépendance externe
- ✅ Compatible avec tous les navigateurs modernes
- ✅ Optimisé pour Astra theme
- ✅ Responsive et accessible

Bon développement ! 🎉
