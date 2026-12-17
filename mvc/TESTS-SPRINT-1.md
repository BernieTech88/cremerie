# Vérifications du Sprint 1

## Environnement

- PHP 8.2.12 et MySQL 8.0.46.
- Dépendances installées avec Composer.
- Tests locaux sur http://localhost:8000.
- Vérifications effectuées par Dmytro Makarenko le 30 novembre 2026.

## Vérifications effectuées

| Test | Résultat attendu | Résultat observé | Statut |
| --- | --- | --- | --- |
| Fiche `/shops/show?id=1` | Afficher les informations de la crèmerie | Nom, description, adresse et ville affichés | Réussi |
| Galerie de photos | Afficher trois photos dans l’ordre prévu | Trois photos affichées sur une ligne sur grand écran | Réussi |
| Avis et moyenne | Afficher deux avis et une moyenne de 4,5/5 | Noms, commentaires, dates et moyenne corrects | Réussi |
| Affichage mobile à 375 px | Présenter un contenu lisible sur une colonne | Photos sur une colonne et textes contenus dans la page | Réussi |
| Fiche `/shops/show?id=2` | Expliquer l’absence de photos et d’avis | Messages affichés et aucune moyenne inventée | Réussi |
| Identifiant inexistant `id=999999` | Signaler une crèmerie introuvable | Message « Crèmerie introuvable. » affiché | Réussi |
| Identifiant invalide `id=abc` | Refuser un identifiant non numérique | Message « Crèmerie introuvable. » affiché | Réussi |

## Vérifications à effectuer après intégration

| Test | Résultat attendu | Statut |
| --- | --- | --- |
| Page d’accueil | Afficher les crèmeries provenant de la base | À tester |
| Navigation accueil → fiche → accueil | Ouvrir la bonne fiche et revenir à la liste | À tester |
| Inscription valide | Créer un compte et enregistrer un mot de passe haché | À tester |
| Inscription invalide | Afficher les erreurs sans créer de compte | À tester |
| Courriel déjà utilisé | Refuser la création d’un compte en double | À tester |
| Connexion valide | Ouvrir une session avec les bonnes informations | À tester |
| Connexion invalide | Refuser l’accès et afficher un message compréhensible | À tester |
| Déconnexion | Fermer la session | À tester |
| Accès protégé | Refuser l’accès sans les autorisations nécessaires | À tester |
| Navigation après connexion | Afficher les liens adaptés à la session | À tester |
| Produit hébergé | Vérifier les parcours du Sprint 1 sur le serveur en ligne | À tester |

## Limites actuelles

La fiche a été vérifiée localement. Les parcours complets de l’accueil,
de l’inscription et de la connexion restent à vérifier après intégration
du travail de Bernard. Les résultats locaux ne confirment pas encore
le fonctionnement du produit hébergé.
## Vérifications après intégration — 2 décembre 2026

Les branches des deux membres ont été réunies dans `integration/sprint-1`.

Résultats observés en local :

- Accueil et liste des crèmeries accessibles.
- Fiche détaillée avec trois photos, description, adresse et avis.
- Messages adaptés en l’absence de photos ou d’avis.
- Inscription d’un client, connexion et déconnexion fonctionnelles.
- Courriel déjà utilisé refusé.
- Mots de passe différents détectés.
- Connexion avec un mauvais mot de passe refusée.
- Accès au formulaire de création refusé aux visiteurs et aux clients.
- Création d’une crèmerie avec un compte propriétaire réussie.
- Navigation commune adaptée à la session.
- Vérification syntaxique PHP réussie dans les contrôleurs, modèles, providers et routes.
- Vérification `git diff --cached --check` réussie avant le commit d’intégration.

## Vérifications WebDev — 4 décembre 2026

Site : https://projet1mvc.e1995103.webdevmaisonneuve.ca/

Résultats observés :

- Page d’accueil accessible et styles chargés.
- Liste des crèmeries accessible.
- Fiche détaillée accessible avec description, adresse et messages d’absence de photos et d’avis.
- Formulaire d’inscription accessible.

Limites et points à reprendre :

- Les données du serveur diffèrent des données de démonstration locales.
- Les trois photos et les avis préparés ne sont pas présents dans la fiche consultée.
- Les styles diffèrent entre certaines pages.
- Chrome a affiché un avertissement « Dangerous site » pendant les vérifications. La page d’accueil s’est ensuite ouverte, mais la cause reste à vérifier.
- Les tests de saisie en ligne ont été suspendus. L’inscription, la connexion et la déconnexion sur WebDev ne sont pas validées par ces vérifications.
- La présence d’un lien vers une fonction prévue pour un sprint suivant ne confirme pas son fonctionnement.

La tâche T10 reste en cours. Les vérifications restantes sont reportées dans la planification du Sprint 2.