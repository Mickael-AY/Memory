# 🎮 Memory Game - Thème God of War

## ✅ Installation terminée !

Toutes les modifications ont été appliquées avec succès :

### 🎨 Design

- ✅ CSS complet avec thème God of War (couleurs nordiques, or et bronze)
- ✅ Polices personnalisées (Cinzel pour les titres, Marcellus pour le texte)
- ✅ Animations et effets visuels
- ✅ Design responsive

### 🃏 Cartes

- ✅ 16 symboles God of War / Mythologie nordique
- ✅ Images placeholder générées automatiquement
- ✅ Noms thématiques : Kratos, Hache Leviathan, Lames du Chaos, Atreus, etc.

### 📄 Pages stylisées

- ✅ Page d'accueil avec formulaire stylisé
- ✅ Plateau de jeu avec compteurs
- ✅ Page de résultats
- ✅ Classement (Hall des Légendes)
- ✅ Profil utilisateur

---

## 🚀 Pour tester l'application

### 1. Vérifier que Laragon est démarré

- MySQL doit être en cours d'exécution
- Apache/PHP doit être actif

### 2. Accéder à l'application

Ouvrez votre navigateur et allez sur :

```
http://localhost/Memory/public/
```

Ou selon votre configuration Laragon :

```
http://memory.test/
```

### 3. Tester le jeu

1. Entrez votre nom de guerrier
2. Choisissez la difficulté (nombre de paires)
3. Cliquez sur "Commencer la Quête"
4. Retournez les cartes pour trouver les paires
5. Terminez la partie pour voir votre score
6. Consultez le classement

---

## 🎨 Personnalisation des images

Les images actuelles sont des **placeholders temporaires**. Pour un meilleur rendu :

### Option 1 : Télécharger des icônes

1. Allez sur [Flaticon.com](https://flaticon.com) ou [Icons8.com](https://icons8.com)
2. Recherchez : "god of war", "viking", "norse mythology", "kratos"
3. Téléchargez des icônes PNG (200x200 ou 300x300px)
4. Renommez-les selon la liste ci-dessous
5. Placez-les dans `public/assets/img/`

### Option 2 : Créer vos propres symboles

Utilisez Canva, Photoshop, GIMP ou Inkscape pour créer des symboles personnalisés.

### Liste des fichiers requis

```
kratos.png      - Portrait de Kratos
axe.png         - Hache Leviathan
blades.png      - Lames du Chaos
atreus.png      - Portrait d'Atreus
midgard.png     - Symbole de Midgard
yggdrasil.png   - Arbre Yggdrasil
thor.png        - Marteau Mjolnir
odin.png        - Symbole d'Odin
valkyrie.png    - Symbole Valkyrie
draugr.png      - Créature Draugr
jormungandr.png - Serpent Jörmungandr
fenrir.png      - Loup Fenrir
rune.png        - Rune nordique
asgard.png      - Symbole d'Asgard
mimir.png       - Tête de Mimir
freya.png       - Portrait de Freya
```

---

## 🎯 Fonctionnalités

### Jeu

- ✅ Système de paires avec flip animation
- ✅ Compteur de coups
- ✅ Chronomètre
- ✅ Détection automatique de fin de partie
- ✅ Difficulté variable (3 à 12 paires)

### Base de données

- ✅ Enregistrement des utilisateurs
- ✅ Sauvegarde des scores
- ✅ Classement par performance
- ✅ Historique des parties

### Design

- ✅ Thème sombre inspiré de God of War
- ✅ Couleurs : or (#c9a961), bronze (#8b6f47), bleu nuit, marron
- ✅ Effets de lueur et ombres
- ✅ Animations fluides
- ✅ Responsive design

---

## 🐛 Dépannage

### Les images ne s'affichent pas

- Vérifiez que les fichiers PNG existent dans `public/assets/img/`
- Vérifiez les permissions du dossier

### Le CSS ne se charge pas

- Vérifiez l'URL : `http://localhost/Memory/public/`
- Videz le cache du navigateur (Ctrl+F5)

### Erreur de connexion à la base de données

- Vérifiez que MySQL est démarré dans Laragon
- Vérifiez que la base `memory` existe
- Re-exécutez le script SQL si nécessaire

### Les cartes ne se retournent pas

- Vérifiez que `game.js` est chargé
- Ouvrez la console du navigateur (F12) pour voir les erreurs

---

## 📝 Structure des fichiers

```
Memory/
├── app/
│   ├── Controllers/     # Logique métier
│   ├── Models/          # Accès aux données
│   └── Views/           # Templates HTML
│       ├── layouts/     # Layout principal
│       ├── home/        # Page d'accueil
│       ├── game/        # Pages de jeu
│       ├── score/       # Classement
│       └── user/        # Profil
├── core/                # Framework MVC
├── public/              # Point d'entrée web
│   ├── index.php
│   └── assets/
│       ├── global.css   # CSS principal God of War
│       ├── img/         # Images des cartes
│       └── js/
│           └── game.js  # Logique du jeu
├── setup_memory.sql     # Script de création BDD
└── composer.json        # Dépendances PHP
```

---

## 🎮 Améliorations possibles

- Ajouter des sons (bruit de cartes, victoire)
- Ajouter des effets de particules
- Mode multijoueur
- Niveaux de difficulté avec temps limité
- Badges et achievements
- Animation de victoire plus élaborée
- Fond animé avec particules
- Mode sombre/clair

---

## 📧 Support

Si vous rencontrez des problèmes, vérifiez :

1. Les logs d'erreur PHP
2. La console du navigateur (F12)
3. Les permissions des fichiers
4. La configuration de Laragon

Bon jeu ! ⚔️🎮
