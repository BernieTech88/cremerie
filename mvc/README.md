# Crèmerie — Projet Web 1

Équipe : Dmytro Makarenko et Bernard St-Hubert.

## Technologies

PHP, MySQL, Twig, HTML et CSS.
Les dépendances PHP sont gérées avec Composer.

## Installation locale

Exécuter les commandes depuis le dossier contenant composer.json et router.php
(dossier mvc dans le dépôt, ou Cremerie-Sprint2 dans l’archive).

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
SOURCE db/seed-locations.sql;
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

La connexion des comptes de démonstration a été vérifiée en local.
Les limites des vérifications sont précisées dans les rapports de tests.

## Organisation

- `controllers/` : traitement des requêtes.
- `models/` : accès aux données avec PDO.
- `views/` : modèles Twig portant l’extension `.php`.
- `routes/` : déclaration et traitement des routes.
- `providers/` : affichage des vues et validation.
- `public/` : styles, scripts et images.
- `db/` : structure SQL et données de démonstration.

## Vérifications

Les résultats et les cas restant à vérifier sont documentés dans :

- `TESTS-SPRINT-1.md` : bilan du premier sprint.
- `TESTS-SPRINT-2.md` : tests du deuxième sprint, corrections après
  intégration et vérifications partielles sur WebDev.

## État actuel — Sprint 2

La version locale comprend la recherche, les filtres et le tri,
les fiches détaillées, la page personnelle des favoris et les
interactions des favoris et des avis sans rechargement complet.

Les formulaires de création et de modification proposent les villes
selon la province. La modification permet l’ajout de photos par URL,
leur aperçu, le retrait et le téléversement de fichiers.
La limite globale de trois photos a été vérifiée en modification.

Les routes `/` et `/home` affichent l’annuaire.
Les menus proposent des liens adaptés au rôle.

Version préparée depuis la branche `fix/sprint-2-local-config`.
L’intégration et le déploiement des derniers correctifs sur WebDev
restent à confirmer. T18 demeure en cours ; les contrôles non exécutés
et les anomalies observées sont indiqués dans le rapport du Sprint 2.

Les scripts SQL fournissent les données initiales. Les enregistrements
créés pendant les tests locaux ne sont pas inclus dans ces scripts.
Les URL contenant localhost doivent être adaptées pour l’hébergement.