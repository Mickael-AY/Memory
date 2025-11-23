# 🎮 Memory Game - God of War Edition

Un jeu de Memory inspiré de l'univers God of War et de la mythologie nordique, développé en PHP avec architecture MVC.

## 🔗 Repository GitHub

**Lien du projet :** [https://github.com/Mickael-AY/Memory](https://github.com/Mickael-AY/Memory)

## ✨ Fonctionnalités

### Jeu Complet

- ✅ Choix du nombre de paires (3 à 12)
- ✅ Tirage aléatoire des cartes
- ✅ Système de retournement avec animation
- ✅ Compteur de coups
- ✅ Chronomètre
- ✅ Détection automatique de fin de partie

### Classement & Profils

- ✅ **Top 10** des meilleurs joueurs (classement par nombre de coups puis temps)
- ✅ **Profils individuels** avec historique des parties
- ✅ Sauvegarde automatique des scores
- ✅ Statistiques détaillées par joueur

### Design God of War

- ✅ Thème sombre et épique
- ✅ Couleurs nordiques (or, bronze, bleu nuit)
- ✅ 16 symboles thématiques (Kratos, Hache Leviathan, Mjolnir, etc.)
- ✅ Polices personnalisées (Cinzel, Marcellus)
- ✅ Effets visuels et animations fluides
- ✅ Design responsive

## 🏗️ Architecture

### Modèle MVC

```
Memory/
├── app/
│   ├── Controllers/    # Logique métier
│   │   ├── GameController.php    # Gestion du jeu
│   │   ├── HomeController.php    # Page d'accueil
│   │   ├── ScoreController.php   # Classement
│   │   └── UserController.php    # Profils
│   ├── Models/         # Accès aux données
│   │   ├── Card.php              # Classe Card (obligatoire)
│   │   ├── User.php              # Gestion utilisateurs
│   │   └── Score.php             # Gestion scores
│   └── Views/          # Templates HTML
│       ├── home/       # Accueil et preview
│       ├── game/       # Jeu et résultats
│       ├── score/      # Classement
│       └── user/       # Profils
├── core/               # Framework MVC
│   ├── BaseController.php
│   ├── Database.php
│   └── Router.php
├── public/             # Point d'entrée web
│   ├── index.php      # Page principale
│   └── assets/
│       ├── godofwar.css   # CSS complet
│       ├── img/           # Images des cartes
│       └── js/
│           └── game.js    # Logique du jeu
└── memory_godofwar.sql    # Script BDD
```

### Classe Card.php

Comme demandé, le projet utilise une **classe Card.php** pour représenter les cartes du jeu :

```php
class Card {
    public int $id;
    public string $value;
    public bool $revealed = false;
    public bool $matched = false;

    public function toArray(): array;
}
```

## 📊 Base de Données

### Tables

- **users** : Joueurs (id, username, created_at)
- **games** : Parties/Scores (id, user_id, pairs, moves, time_seconds, created_at)

### Script SQL

Le fichier `memory_godofwar.sql` contient la structure complète de la base de données.

## 🚀 Installation

### 1. Cloner le projet

```bash
git clone https://github.com/Mickael-AY/Memory.git
cd Memory
```

### 2. Configuration

- Placer le projet dans votre serveur web (Laragon, XAMPP, etc.)
- Copier `.env.example` vers `.env` et configurer la base de données

### 3. Base de données

```bash
mysql -u root < memory_godofwar.sql
```

Ou via phpMyAdmin/HeidiSQL

### 4. Accès

```
http://localhost/Memory/public/
```

ou

```
http://memory.test/
```

## 🎮 Utilisation

1. **Accueil** : Entrez votre nom et choisissez la difficulté
2. **Jeu** : Retournez les cartes pour trouver les paires
3. **Résultat** : Consultez vos statistiques
4. **Classement** : Comparez-vous aux autres joueurs
5. **Profil** : Suivez votre progression

## 🃏 Cartes Disponibles

16 symboles de la mythologie nordique / God of War :

- Kratos, Atreus, Freya
- Hache Leviathan, Lames du Chaos
- Mjolnir (Marteau de Thor)
- Yggdrasil (Arbre monde)
- Valkyrie, Draugr
- Jörmungandr, Fenrir
- Runes nordiques
- Symboles : Midgard, Asgard, Odin, Mimir

## 📝 Compétences Démontrées

✅ **Création base de données** avec relations
✅ **Sessions PHP** pour gérer les utilisateurs et parties
✅ **Classes et POO** (Card, User, Score)
✅ **Algorithmie** (shuffle, détection paires, classement)
✅ **Architecture MVC** complète
✅ **JavaScript** pour interactivité
✅ **CSS avancé** avec animations
✅ **Design responsive**

## 🏆 Classement

Le classement trie les joueurs par :

1. Nombre de coups (croissant)
2. Temps (croissant)

Les 10 meilleurs scores sont affichés.

## 👤 Profils Individuels

Chaque joueur peut :

- Voir son historique complet
- Consulter ses statistiques
- Suivre sa progression

## 🎨 Thème God of War

### Couleurs

- Or : #c9a961
- Bronze : #8b6f47
- Bleu nuit : #1a1f3a
- Marron foncé : #2c1810

### Polices

- **Cinzel** : Titres et navigation
- **Marcellus** : Contenu

## 📱 Responsive

Le jeu s'adapte aux écrans mobiles, tablettes et desktop.

## 🔧 Technologies

- **Backend** : PHP 8.1+ avec architecture MVC
- **Frontend** : HTML5, CSS3, JavaScript ES6
- **Base de données** : MySQL 8.0
- **Serveur** : Apache (Laragon/XAMPP)
- **Autoload** : Composer PSR-4

## 📄 License

Projet éducatif - Formation développement web

## 👨‍💻 Auteur

**Mickael AY**

- GitHub : [@Mickael-AY](https://github.com/Mickael-AY)
- Email : mickaelayilan@hotmail.com

---

⚔️ **Que les dieux nordiques vous accompagnent dans votre quête !** ⚔️
