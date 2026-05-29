# Cache Busting - Documentation

## Vue d'ensemble

Le système de cache busting automatique du thème enfant Boturea utilise `filemtime()` pour générer un numéro de version unique basé sur **la date de dernière modification** de chaque fichier CSS/JS.

Cela signifie :
- ✅ Chaque fois que tu modifies un fichier CSS ou JS, le navigateur le recharge automatiquement
- ✅ Pas besoin de vider le cache WordPress manuellement
- ✅ Les anciens fichiers cachés sont ignorés quand un fichier change
- ✅ Parfait pour le développement et les mises en production

## Comment ça marche

### Structure technique

```php
wp_enqueue_style(
    'boturea-nav',
    get_stylesheet_directory_uri() . '/boturea-nav.css',
    ['dependencies'],
    filemtime( get_stylesheet_directory() . '/boturea-nav.css' )  // ← Version = timestamp
);
```

Quand WordPress enqueue le style, la version devient l'URL :
```
/wp-content/themes/_astra-child/boturea-nav.css?ver=1748370120
```

Le `?ver=1748370120` (timestamp) change à chaque modification, forçant le navigateur à recharger.

## Fichiers concernés

### CSS - Cache busting automatique ✅
- `style.css` - Style principal du thème enfant
- `boturea-nav.css` - Navigation
- `front-page.css` - Page d'accueil
- `shop.css` - Page boutique
- `single-product.css` - Page détail produit
- `cart-custom.css` - Page panier
- `checkout-custom.css` - Page commande
- `thankyou-custom.css` - Page confirmation

### JavaScript - Cache busting automatique ✅
- `boturea-nav.js` - Navigation interactive
- `single-product.js` - Page détail produit
- `shop-slider.js` - Galerie produits
- `shop-carousel.js` - Carousel boutique
- `cart-custom.js` - Panier (jQuery)
- `checkout-custom.js` - Checkout (jQuery)
- `home-reveal.js` - Animations page d'accueil

## Workflow développement

```bash
# 1. Modifier un fichier CSS/JS
nano /path/to/thème/shop.css

# 2. Rafraîchir la page du site
# → Le navigateur charge automatiquement la nouvelle version
# Pas de `git push` requis pour voir les changements !

# 3. Quand tu es satisfait, commit et push
git add shop.css
git commit -m "Update shop carousel styling"
git push
```

## Helper function

Pour ajouter un nouveau fichier CSS/JS avec cache busting, utilise :

```php
function boturea_enqueue_new_style() {
    if ( is_page( 'ma-page' ) ) {
        wp_enqueue_style(
            'boturea-ma-page',
            get_stylesheet_directory_uri() . '/ma-page.css',
            [],
            filemtime( get_stylesheet_directory() . '/ma-page.css' )  // Cache busting auto
        );
    }
}
add_action( 'wp_enqueue_scripts', 'boturea_enqueue_new_style', 30 );
```

Ou utilise la helper function :

```php
wp_enqueue_style(
    'boturea-ma-page',
    get_stylesheet_directory_uri() . '/ma-page.css',
    [],
    boturea_get_file_version( '/ma-page.css' )
);
```

## Gestion des dépendances

Les dépendances JS/CSS sont aussi prises en compte :

```php
wp_enqueue_style(
    'boturea-nav',
    get_stylesheet_directory_uri() . '/boturea-nav.css',
    ['boturea-cormorant'],  // ← Charge la font avant ce CSS
    filemtime( get_stylesheet_directory() . '/boturea-nav.css' )
);
```

## Vérification du cache

Pour vérifier que le cache busting fonctionne :

1. **Ouvre DevTools** (F12)
2. **Onglet Network**
3. **Rafraîchis la page**
4. Clique sur un fichier CSS/JS
5. Tu dois voir : `?ver=1748370120` (ou un autre timestamp)

## Performance

✅ **Avantages:**
- Développement plus rapide (pas de cache manuel à vider)
- Utilisateurs toujours à jour (voir les derniers changements)
- Pas de fichiers obsolètes cachés

⚠️ **Notes:**
- Sur production, les fichiers sont cachés par les navigateurs (Normal)
- Les utilisateurs reçoivent les nouvelles versions automatiquement
- Pas d'impact sur les performances (temps de calcul minimal)

## Troubleshooting

**Q: Je vois toujours l'ancienne version ?**
A: 
- Vide le cache navigateur (Ctrl+Shift+Del)
- Ou force un hard refresh (Ctrl+Shift+R)
- Ou désactive le cache du navigateur en DevTools

**Q: Le timestamp ne change pas ?**
A: 
- Assure-toi que le fichier a bien été modifié
- Le timestamp ne change que si le fichier est sauvegardé

**Q: Comment fonctionnent les fonts Google ?**
A: Les fonts Google n'ont pas besoin de cache busting (elles sont externes)

---

**Dernière mise à jour:** Mai 2024
**Gestion:** Automatique via `filemtime()`
