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