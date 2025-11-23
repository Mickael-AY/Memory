# Images God of War - Instructions

Ce dossier doit contenir les images des cartes du Memory avec le thème God of War.

## Images requises (format PNG recommandé)

Vous devez créer ou trouver 16 images avec les noms suivants :

1. `kratos.png` - Portrait de Kratos
2. `axe.png` - Hache Leviathan
3. `blades.png` - Lames du Chaos
4. `atreus.png` - Portrait d'Atreus
5. `midgard.png` - Symbole de Midgard
6. `yggdrasil.png` - L'arbre Yggdrasil
7. `thor.png` - Marteau Mjolnir
8. `odin.png` - Symbole d'Odin (corbeau, œil)
9. `valkyrie.png` - Symbole Valkyrie
10. `draugr.png` - Créature Draugr
11. `jormungandr.png` - Serpent Jörmungandr
12. `fenrir.png` - Loup Fenrir
13. `rune.png` - Rune nordique
14. `asgard.png` - Symbole d'Asgard
15. `mimir.png` - Tête de Mimir
16. `freya.png` - Portrait de Freya

## Recommandations

- **Taille recommandée** : 200x200px ou 300x300px
- **Format** : PNG avec fond transparent de préférence
- **Style** : Symboles/icônes simples et reconnaissables
- **Copyright** : Utilisez des images libres de droits ou créez vos propres symboles inspirés

## Sources possibles

1. **Créer vos propres symboles** avec des outils comme :

   - Canva (gratuit)
   - Inkscape (gratuit, open source)
   - Photoshop
   - GIMP (gratuit)

2. **Sites d'icônes gratuites** :

   - Flaticon.com (recherchez "viking", "norse", "mythology")
   - IconFinder.com
   - Icons8.com
   - The Noun Project

3. **Polices de symboles nordiques** :
   - Utilisez des polices runiques pour créer des symboles

## Alternative rapide

Si vous n'avez pas encore les images, vous pouvez temporairement :

- Créer des images avec du texte simple sur fond coloré
- Utiliser des émojis convertis en images
- Utiliser des placeholders avec initiales (K pour Kratos, A pour Axe, etc.)

## Exemple de création rapide avec code

Vous pouvez générer des placeholders simples avec ce code PHP :

```php
<?php
$symbols = ['kratos', 'axe', 'blades', 'atreus', 'midgard', 'yggdrasil',
            'thor', 'odin', 'valkyrie', 'draugr', 'jormungandr', 'fenrir',
            'rune', 'asgard', 'mimir', 'freya'];

foreach ($symbols as $symbol) {
    $img = imagecreate(200, 200);
    $bg = imagecolorallocate($img, 45, 30, 20);
    $text = imagecolorallocate($img, 201, 169, 97);
    imagestring($img, 5, 70, 95, strtoupper($symbol[0]), $text);
    imagepng($img, __DIR__ . "/{$symbol}.png");
    imagedestroy($img);
}
?>
```
