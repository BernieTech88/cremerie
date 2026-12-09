# Vérifications du Sprint 2

## Environnement et portée

Tests manuels réalisés en local les 5, 6 et 7 décembre 2026.

- PHP 8.2.12 et MySQL 8.0.46.
- Navigateur : Google Chrome.
- Adresse locale : http://localhost:8000.
- Affichage vérifié sur ordinateur et à une largeur mobile de 375 px.
- Version du code testée jusqu’au commit 2b827b3.

Les résultats ci-dessous concernent la version locale de Dmytro.
Ils ne constituent pas une validation du déploiement WebDev.

## T11 — Recherche, filtres et tri

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Recherche « Cornet » | Le Cornet du Quartier est affiché seul. | Réussi |
| Filtre par province Québec | Seules les crèmeries du Québec sont affichées. | Réussi |
| Filtre par ville Ottawa | La Pause Vanille est affichée seule. | Réussi |
| Province Québec et ville Ottawa | Aucun résultat ; les deux filtres sont appliqués ensemble. | Réussi |
| Tri Z à A | Les crèmeries sont affichées dans l’ordre alphabétique inverse. | Réussi |
| Recherche « zzzztest » | Compteur à zéro et message d’absence de résultats. | Réussi |
| Réinitialisation | Les critères sont effacés et la liste complète revient. | Réussi |
| API de recherche | Réponse HTTP 200 au format JSON UTF-8. | Réussi |
| Recherche sans rechargement | Requêtes de type fetch visibles dans Network, lancées par search.js. | Réussi |
| Navigation précédent/suivant | Les critères et les résultats sont restaurés. | Réussi |
| Actualisation de la page | Les critères présents dans l’URL sont conservés. | Réussi |
| Lien Voir après recherche | La bonne fiche s’ouvre avec ses photos et ses avis. | Réussi |
| Affichage mobile | Filtres lisibles et tableau défilant horizontalement ; liens Voir accessibles. | Réussi |
| Recherche sans JavaScript | La recherche « Cornet » fonctionne après désactivation de JavaScript et actualisation de la page. | Réussi |
| Erreur réseau et reprise | En mode Offline, un message d’erreur apparaît et les anciens résultats restent affichés. Après rétablissement du réseau, la recherche « Vanille » réussit. | Réussi |

## T13 — Page Mes favoris

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Compte Élodie | Le Cornet du Quartier apparaît dans ses favoris. | Réussi |
| Compte Alex | Le message d’absence de favoris est affiché. | Réussi |
| Visiteur non connecté | Redirection vers la page de connexion. | Réussi |
| Paramètre user_id=1 dans l’URL sous Élodie | Le contenu reste celui de la session d’Élodie. | Réussi |
| Lien Voir | La fiche de la crèmerie sélectionnée s’ouvre. | Réussi |
| Affichage mobile | Le tableau défile horizontalement et le lien Voir reste accessible. | Réussi |

L’ajout et le retrait des favoris par l’API de Bernard restent à
vérifier après intégration de T12.

## T15 — Villes selon la province

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Sélection du Québec | Six villes québécoises sont proposées. | Réussi |
| Passage de Québec à Ontario | Le choix précédent est effacé ; seule Ottawa est proposée. | Réussi |
| Sélection d’Alberta | Message indiquant qu’aucune ville n’est disponible dans les données locales. | Réussi |
| Retour au choix vide de province | Le champ Ville demande de sélectionner une province. | Réussi |
| Réseau simulé hors ligne | Un message explique que les villes ne peuvent pas être chargées. | Réussi |
| Rétablissement du réseau et nouveau choix | Les villes sont chargées et le message d’erreur disparaît. | Réussi |
| Retour après erreur de nom | Québec et Montréal restent sélectionnés. | Réussi |
| Identifiant Ottawa envoyé avec Québec via DevTools | Le serveur refuse la combinaison et affiche une erreur de ville. | Réussi |
| Affichage mobile | Les listes et les messages restent dans la largeur du formulaire. | Réussi |

Le chargement utilise POST /api/cities.

Une anomalie a été découverte pendant les tests : un nom composé
uniquement d’espaces était accepté. L’ajout de trim() avant validation
corrige ce comportement. Le nouveau test a confirmé le refus du nom.
La ligne de test créée avant la correction a été supprimée de la base.

## T16 — Champs et aperçus des images

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| URL d’une image locale existante | L’aperçu est affiché. | Réussi |
| Ajout de champs | Trois champs maximum ; le bouton est désactivé à cette limite. | Réussi |
| Retrait du deuxième champ | Deux champs restent, les numéros sont actualisés et l’ajout redevient possible. | Réussi |
| Effacement du dernier champ | L’URL et l’aperçu sont effacés ; un champ reste disponible. | Réussi |
| Texte « bonjour » comme URL | Un message indique qu’une URL http ou https valide est nécessaire. | Réussi |
| URL d’un fichier image inexistant | Un message indique que l’image ne peut pas être affichée. | Réussi |
| Création avec trois photos | Les trois photos sont affichées dans le bon ordre sur la nouvelle fiche. | Réussi |
| Retour après erreur de nom | L’URL et son aperçu sont restaurés. | Réussi |
| URL invalide envoyée avec validation du navigateur désactivée | Le serveur affiche une erreur de format de l’URL. | Réussi |
| Affichage mobile | Le champ, l’aperçu et les boutons restent dans le formulaire. | Réussi |
| Plus de trois photos envoyées via DevTools | Le serveur refuse les quatre URL et affiche « Vous pouvez ajouter trois photos maximum. ». | Réussi |
| Création sans photo | La crèmerie est créée et sa fiche affiche « Aucune photo disponible pour cette crèmerie. ». | Réussi |
| Navigation au clavier du formulaire de création | Le focus est visible avec Tab ; Ajouter une photo fonctionne avec Entrée et place le focus dans le nouveau champ ; Shift+Tab permet de revenir en arrière. | Réussi |
La crèmerie « Crèmerie Démo Photos » a été créée pour vérifier
la sauvegarde et l’affichage des trois photos.

Les URL localhost utilisées pour ces tests concernent uniquement
l’environnement local et doivent être adaptées pour une démonstration
sur le serveur WebDev.

## Vérifications techniques réalisées

- Contrôle de syntaxe PHP des modèles et contrôleurs modifiés.
- Contrôle de syntaxe du fichier de routes après modification.
- git diff --check : aucune erreur d’espacement restante.
- Vérification des requêtes fetch de recherche dans Chrome DevTools.

## Vérifications restant à effectuer — T18

- Parcours au clavier des autres formulaires après intégration.
- Intégration avec T12 : ajout et retrait des favoris.
- Intégration avec T14 : création, modification, suppression et droits d’accès.
- Connexion de T15 et T16 au formulaire de modification de Bernard.
- Intégration avec T17 : ajout d’avis, validation et autorisations.
- Vérification des parcours principaux après fusion des branches.
- Vérification du site déployé sur WebDev.

T18 reste en cours tant que ces vérifications ne sont pas terminées.