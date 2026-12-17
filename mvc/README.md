# Crèmerie — Projet Web 1

Équipe : Dmytro Makarenko et Bernard St-Hubert.

## Technologies

PHP, MySQL, Twig, HTML, CSS et JavaScript.
Les dépendances PHP sont gérées avec Composer.

## Installation locale

Exécuter les commandes depuis le dossier contenant composer.json et router.php
(dossier mvc dans le dépôt et dans l’archive du Sprint 3).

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
SOURCE db/seed-sprint3.sql;
```
Le fichier seed-sprint3.sql ajoute un produit fictif, une commande
de démonstration et des coordonnées fictives pour tester le tri
par proximité. Il est réservé à une base de démonstration.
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

http://localhost:8000/shop/show?id=1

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
- `TESTS-SPRINT-3.md` : profil, commandes, validation JavaScript,
  sécurité, accessibilité, affichage mobile et tri par proximité.

## État actuel — Sprint 3

La version locale comprend :
- la recherche, les filtres et le tri alphabétique des crèmeries ;
- les fiches détaillées, les favoris et les avis sans rechargement complet ;
- la consultation et la modification du profil du compte connecté ;
- la liste des commandes du client et leurs détails ;
- la visibilité des mots de passe, leur confirmation à l’inscription
  et la vérification progressive du courriel par API ;
- la protection de la gestion des commandes par rôle, propriétaire
  et jeton CSRF ;
- la création d’une commande et de son article dans une transaction ;
- le tri par proximité avec autorisation de géolocalisation.

Les crèmeries sans coordonnées apparaissent à la fin du tri par
proximité. Les distances sont calculées à vol d’oiseau.
Pour ce tri, la latitude et la longitude autorisées sont envoyées
à notre API de recherche, qui calcule la distance en SQL (Haversine).
Elles ne sont pas ajoutées à l’URL de navigation ni enregistrées en base
par l’application. Elles figurent dans la requête API et peuvent donc
apparaître dans les journaux HTTP du serveur.

Les vérifications locales sont détaillées dans TESTS-SPRINT-3.md.
Elles comprennent les accès entre comptes, les validations,
l’affichage mobile et la navigation au clavier.

Les modifications de Dmytro sont proposées dans la PR no 1 :
https://github.com/BernieTech88/cremerie/pull/1

La PR no 1 a été fusionnée dans integration/sprint-2.
Cette archive combine la base docs/sprint-3-webdev (02120f0) et
les apports de fusion/merge-sprint-3 (d1c6669), en conservant les
validations et protections des commandes du Sprint 3.
Le thème clair/sombre et les scripts d’avis et de favoris de Bernard
sont intégrés. La vérification de cette archive dans l’environnement
local et le déploiement de cette version combinée restent à confirmer.
Les contrôles restant du Sprint 2 sont décrits dans TESTS-SPRINT-2.md.

Les scripts SQL fournissent les données initiales.
Les comptes supplémentaires, produits, commandes et coordonnées
fictives créés pendant les essais locaux ne sont pas inclus
automatiquement dans ces scripts.
Les URL contenant localhost doivent être adaptées pour l’hébergement.

## Version combinée — installation et hébergement

Les scripts d’installation SQL sont réservés à une nouvelle base de
 démonstration. Ne pas les importer sur la base WebDev existante.
Le fichier seed-locations.sql associe les villes aux provinces par code
et évite de dépendre de leurs identifiants numériques.

Le dossier vendor/ est produit par composer install. config.local.php
est propre à chaque ordinateur : conserver la configuration existante
lors de la copie des fichiers, sans la partager ni l’écraser.
Après déploiement de la version combinée, vérifier au minimum :
connexion, profil, détail d’une commande, thème et tri par proximité.
Les résultats WebDev du 16 décembre concernent la version observée ce
jour-là, et ne prouvent pas le déploiement de cette nouvelle archive.
