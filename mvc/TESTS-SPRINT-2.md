# Vérifications du Sprint 2

## Environnement et portée

Tests manuels réalisés en local les 5, 6 et 7 décembre 2026.

- PHP 8.2.12 et MySQL 8.0.46.
- Navigateur : Google Chrome.
- Adresse locale : http://localhost:8000.
- Affichage vérifié sur ordinateur et à une largeur mobile de 375 px.
- Version du code testée jusqu’au commit 2b827b3.

Les sections T11 à T16 présentent les tests locaux avant intégration.
La section T18 distingue les tests locaux après intégration et les
vérifications partielles sur WebDev. Le déploiement n’est pas
entièrement validé.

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

## T18 — Vérifications après intégration, le 9 décembre 2026

Les sections précédentes décrivent les vérifications des 5, 6 et
7 décembre, avant intégration. Les résultats suivants concernent
la branche fix/sprint-2-local-config, jusqu’au commit bf05b20.

### Vérifications locales

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Connexion à la base locale | Le chargement depuis config.local.php a été rétabli ; les données locales sont affichées. | Réussi |
| Favoris après intégration | Correction de la méthode API manquante et du bouton initial ; ajout et retrait vérifiés, avec messages et persistance dans la liste personnelle. | Réussi |
| Avis sans note | Le navigateur empêche l’envoi et demande une note. | Réussi |
| Publication d’un avis | L’avis apparaît immédiatement, la moyenne est actualisée et la saisie est effacée. | Réussi |
| Persistance de l’avis | Après actualisation, l’avis et la moyenne restent affichés. | Réussi |
| Deuxième avis du même client | Un message indique qu’un avis existe déjà pour cette crèmerie. | Réussi |
| Consultation des avis sans connexion | Les avis restent visibles et la forme de publication est masquée. | Réussi |
| Création avec trois URL | Les trois photos sont enregistrées et affichées. | Réussi |
| Province et ville en modification | Le changement vers Ontario efface Montréal et propose Ottawa ; Ottawa et Ontario sont enregistrés. | Réussi |
| Nom composé d’espaces en modification | Après correction avec trim(), le serveur refuse le nom et affiche une erreur. | Réussi |
| Retour après erreur de nom | Ontario, Ottawa et les photos existantes restent affichés. | Réussi |
| Ajout d’une quatrième photo par URL | Le serveur refuse et conserve les données du formulaire. | Réussi |
| Suppression d’une photo | Seule la photo cochée disparaît de la fiche. | Réussi |
| Ajout par URL en modification | La nouvelle photo est enregistrée dans la place disponible. | Réussi |
| Retrait et ajout dans le même envoi | Le remplacement est accepté ; trois photos restent affichées. | Réussi |
| Remplacement par Choose Files | Le fichier WebP est enregistré ; son adresse contient /public/uploads/shops/. | Réussi |
| Quatrième photo par Choose Files | Le serveur affiche le message de limite globale et conserve la forme. | Réussi |
| Client ouvrant les formes de création et de modification | Redirection vers l’annuaire ; les formes du propriétaire ne sont pas accessibles. | Réussi |
| Visiteur ouvrant la forme de modification | Redirection vers /home. | Réussi |
| Suppression par le propriétaire | La crèmerie de test no 8 est supprimée ; les six autres restent dans la liste. | Réussi |
| Affichage mobile du formulaire de modification à 375 px | Les champs, photos et boutons restent dans la largeur du formulaire. | Réussi |
| Navigation au clavier du formulaire de modification | Le focus noir est visible ; Tab atteint tous les champs et boutons, y compris le dernier ; Shift+Tab revient en arrière. | Réussi |

### Contrôles directs des requêtes — 10 décembre 2026

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Avis envoyé sans session | HTTP 403 et message demandant un compte client. | Réussi |
| URL « bonjour » envoyée directement en modification | Le serveur renvoie le formulaire avec une erreur de format de l’URL. | Réussi |
| ID d’une photo de la crèmerie no 1 envoyé pour modifier la crèmerie no 6 | Le serveur refuse avec « Sélection de photos invalide. ». | Réussi |
| Favori envoyé sans session | HTTP 401 et message demandant une connexion. | Réussi |
| Création, modification et suppression sans session | Les trois requêtes POST redirigent vers /login. | Réussi |
| Création, modification et suppression sous Élodie | Les trois requêtes POST redirigent vers /login ; fetch affiche la réponse finale HTTP 200 de la page de connexion. | Réussi |
| Note 6 envoyée directement par le client | HTTP 422 et message demandant une note entre 1 et 5. | Réussi |
| Avis envoyé par le propriétaire Alex | HTTP 403 et message demandant un compte client. | Réussi |

Les essais directs de modification et de suppression sous le compte
client utilisent un identifiant inexistant afin de ne pas toucher
aux données de démonstration.

La crèmerie « Test Intégration Sprint 2 » a servi aux vérifications
de modification et de photos, puis a été supprimée.


### Vérifications partielles sur WebDev

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Recherche « orange » | Seule cone orange est affichée. | Réussi |
| Recherche sans résultat et réinitialisation | Le message d’absence de résultat apparaît ; la réinitialisation rétablit les trois crèmeries. | Réussi |
| Tri Z à A | Les trois noms sont affichés dans l’ordre inverse. | Réussi |
| Filtres province et ville | Ontario et Laval ne donnent aucun résultat ; Québec et Montréal affichent les trois crèmeries. | Réussi |
| Fiche cone Fraise | Description et adresse affichées ; messages d’absence de photos, produits et avis. | Réussi |
| Favoris sans connexion | Redirection vers la connexion. | Réussi |
| Encodage de la connexion | Certains caractères accentués sont remplacés par « � ». | À corriger |
| Accès à /shop/create | Chrome affiche « Dangerous site » ; avertissement non contourné. | Bloqué |

Ces résultats ne constituent pas une validation complète de WebDev.
Bernard a confirmé l’intégration et le déploiement de la branche
fix/sprint-2-local-config sur WebDev.

Lors d’une nouvelle tentative d’accès au site pour préparer la
présentation, Chrome a de nouveau affiché « Dangerous site ».
L’avertissement n’a pas été contourné et aucun identifiant n’a été
saisi. La vérification des correctifs sur WebDev reste donc bloquée.

La démonstration est préparée sur la version locale.

## Vérifications restant à effectuer — T18

- Compléter les vérifications mobile et clavier des autres formulaires sur la version intégrée ; le formulaire de modification des crèmeries a été vérifié.
- Compléter les contrôles directs des autres API ; les requêtes de gestion des crèmeries sans session et sous un compte client, ainsi que les restrictions de publication d’avis, ont été vérifiées.
- Vérifier les restrictions entre deux propriétaires différents.
- Reprendre les validations des photos à la création sur la version intégrée.
- Compléter la vérification des types de fichiers acceptés à l’envoi.
- Vérifier les corrections déployées sur WebDev après résolution du signalement Chrome et du problème d’encodage.

T18 reste en cours. Les cas non exécutés ne sont pas considérés comme validés.