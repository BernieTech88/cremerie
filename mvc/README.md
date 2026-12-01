# Crèmerie — Projet Web 1

Équipe : Dmytro Makarenko et Bernard St-Hubert.

## Technologies

PHP, MySQL, Twig, HTML et CSS.
Les dépendances PHP sont gérées avec Composer.

## Installation locale

Exécuter les commandes depuis le dossier `mvc`.

### 1. Installer les dépendances

```powershell
composer install
```

### 2. Configurer la connexion MySQL

Copier `config.local.example.php` vers `config.local.php`.

Adapter le nom de la base, le nom d’utilisateur et le mot de passe
à votre installation. Le fichier `config.local.php` est ignoré par Git.

### 3. Préparer la base de données

Démarrer MySQL, puis ouvrir son client avec votre compte local :

```powershell
mysql --default-character-set=utf8mb4 -h 127.0.0.1 -P 3306 -u root -p
```

Si la commande `mysql` n’est pas disponible, utiliser le chemin
du client installé sur votre ordinateur.

Dans le client MySQL, importer les fichiers dans cet ordre :

```sql
SOURCE db/cremerie.sql;
SOURCE db/seed.sql;
SOURCE db/seed-images.sql;
```

Ces fichiers sont prévus pour une nouvelle installation.
Ne pas les réexécuter sur une base déjà remplie.

`db/update-demo.sql` a servi à mettre à jour une ancienne version
des données de démonstration. Il n’est pas nécessaire après
l’importation du fichier `seed.sql` actuel.

### 4. Démarrer le serveur local

```powershell
php -S localhost:8000 router.php
```

Ouvrir la fiche de démonstration :

http://localhost:8000/shops/show?id=1

L’identifiant peut varier si la base contenait déjà des données.

Pour arrêter le serveur, appuyer sur Ctrl + C.

## Comptes de démonstration

| Rôle | Courriel |
| --- | --- |
| Propriétaire | alex.owner@example.com |
| Client — Élodie | camille.client@example.com |
| Client — Hugo | sam.client@example.com |

Mot de passe des comptes fictifs : `DemoCremerie2026!`

La connexion et l’inscription restent à vérifier après intégration.

## Organisation

- `controllers/` : traitement des requêtes.
- `models/` : accès aux données avec PDO.
- `views/` : modèles Twig portant l’extension `.php`.
- `routes/` : déclaration et traitement des routes.
- `providers/` : affichage des vues et validation.
- `public/` : styles, scripts et images.
- `db/` : structure SQL et données de démonstration.

## Vérifications

Les résultats des tests locaux et les vérifications restantes
sont présentés dans `TESTS-SPRINT-1.md`.

## État actuel

La fiche d’une crèmerie affiche les informations, jusqu’à trois photos,
les avis et la moyenne des notes. Elle s’adapte aux petits écrans.

L’intégration avec l’accueil et l’authentification, ainsi que les tests
du produit hébergé, restent à terminer.