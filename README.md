# LEGO Star Wars — Catalogue & Favoris

## Fonctionnalités

### Authentification
- Inscription, connexion, déconnexion
- Mémorisation de session

### Catalogue
- Affichage de tous les sets LEGO Star Wars récupérés via l'API Rebrickable
- **Recherche** par nom ou référence de set
- **Filtres avancés** : sous-thème, année min/max, nombre de pièces min/max
- **Tri** : par année, nombre de pièces, nom, popularité
- Page de détail avec lien vers Rebrickable

### Favoris & Collection
- ⭐ Ajouter/retirer un set de ses **favoris**
- 📦 Marquer les sets que l'on **possède** (collection personnelle)

### Notes & Commentaires
- ⭐ **Noter** un set de 1 à 5 étoiles (note moyenne affichée)
- 💬 **Commenter** un set et supprimer ses propres commentaires

### Profil utilisateur
- Photo de profil (upload d'image)
- Bio personnalisée
- Onglets **Favoris** / **Collection** sur le profil
- Statistiques : favoris, collection, abonnés, abonnements

### Communauté
- Liste de tous les membres classés par nombre de favoris
- **Suivre / ne plus suivre** un utilisateur
- 🏆 **Top 10** des sets les plus mis en favoris
- Accès au profil de chaque membre

---

## Prérequis

- PHP 8.2+
- Composer
- Node.js
- Une clé API Rebrickable — gratuite sur [rebrickable.com/api](https://rebrickable.com/api/)

---

## Installation

**1. Cloner le projet**
```bash
git clone https://github.com/AL68poulain/site-Lego_Projet_1
cd site-Lego_Projet_1
```

**2. Installer les dépendances**
```bash
composer install
npm install
```

**3. Configurer l'environnement**
```bash
copy .env.example .env
php artisan key:generate
```

Ouvre `.env` et renseigne ta clé API : (pas obligatoire mais permet de voir plus de set)
```
REBRICKABLE_API_KEY=cle_api
```

**4. Migrations et lien de stockage**
```bash
php artisan migrate
php artisan storage:link
```

**5. Seeder **

Les 101 sets Star Wars sont inclus dans le projet (`database/data/lego_sets.json`), aucun appel API nécessaire pour le seeder.

```bash
php artisan db:seed
```

Cela crée :
- 11 utilisateurs (dont `test@example.com` / `password`)
- Entre 5 et 15 favoris par utilisateur
- Entre 2 et 8 sets dans la collection de chaque utilisateur
- Des notes (3 à 5 ⭐) sur chaque favori
- 1 à 3 commentaires par utilisateur
- 2 à 5 abonnements entre utilisateurs

---

## Commandes utiles

| Commande | Description |
|---|---|
| `php artisan db:seed` | Réinitialise les users sans toucher aux sets |
| `php artisan migrate:fresh --seed` | Repart de zéro (migrations + sets + users) |

---

## Synchronisation API

Au premier chargement du catalogue, si la BDD est vide, les sets sont chargés automatiquement depuis l'API Rebrickable (tous les sous-thèmes Star Wars).

Tu peux aussi forcer une mise à jour en cliquant sur **"Synchroniser l'API"** dans le catalogue (compte requis).

---

## Structure du projet

```
app/
├── Http/Controllers/
│   ├── AuthController.php        # Connexion / inscription
│   ├── LegoSetController.php     # Catalogue, filtres, synchro API
│   ├── FavoriteController.php    # Gestion des favoris
│   ├── OwnedSetController.php    # Gestion de la collection
│   ├── CommentController.php     # Commentaires
│   ├── RatingController.php      # Notes 1–5 étoiles
│   ├── ProfileController.php     # Profil utilisateur
│   ├── FollowController.php      # Système d'abonnements
│   └── CommunityController.php   # Page communauté + classement
├── Models/
│   ├── User.php
│   ├── LegoSet.php
│   ├── Favorite.php
│   ├── Comment.php
│   └── Rating.php
resources/views/
├── layouts/app.blade.php         # Layout principal
├── auth/                         # Login / register
├── catalogue/                    # Liste et détail des sets
├── favorites/                    # Favoris de l'utilisateur
├── owned/                        # Collection de l'utilisateur
├── profile/                      # Profil (show + edit)
└── community/                    # Membres + classement
database/
├── migrations/                   # 10 migrations
├── seeders/
│   ├── DatabaseSeeder.php        # Seeder principal
│   └── LegoSetSeeder.php         # Charge les sets depuis le JSON local
└── data/
    └── lego_sets.json            # 101 sets Star Wars (pas besoin d'API)
```

---

## Base de données

| Table        | Description                                    |
|--------------|------------------------------------------------|
| `users`      | Utilisateurs (avec avatar et bio)              |
| `lego_sets`  | Sets LEGO Star Wars synchronisés depuis l'API  |
| `favorites`  | Pivot user ↔ lego_set (favoris)                |
| `owned_sets` | Pivot user ↔ lego_set (collection possédée)    |
| `ratings`    | Notes 1–5 par utilisateur et par set           |
| `comments`   | Commentaires par utilisateur et par set        |
| `follows`    | Pivot follower ↔ followed (abonnements)        |
