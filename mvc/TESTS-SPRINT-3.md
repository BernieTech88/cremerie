# Vérifications du Sprint 3

## Environnement

- Environnement local : http://localhost:8000.
- Navigateur : Google Chrome.
- Branche actuelle : feature/sprint-3-security.
- Ces résultats ne constituent pas une validation de WebDev.

## T19 — Consultation et modification du profil

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Ouverture du formulaire | Le prénom, le nom et le courriel du compte connecté sont préremplis. Les champs complémentaires sont présents. | Réussi |
| Enregistrement du code postal seul | Le code postal apparaît sur la page du compte, même sans téléphone, adresse ou ville. | Réussi |
| Persistance du code postal | Après actualisation et réouverture du formulaire, la valeur est conservée. | Réussi |
| Prénom composé uniquement d’espaces | Le serveur refuse la saisie et affiche une erreur. Les autres valeurs restent dans le formulaire. | Réussi |
| Annulation après une erreur | Le prénom et le courriel enregistrés restent inchangés. | Réussi |
| Date de naissance future | La date 2030-01-01 est refusée avec un message explicite. | Réussi |
| Date et ville valides | La date 1990-05-15 et Montréal sont enregistrés ; Québec est affiché comme province. | Réussi |
| Courriel déjà utilisé | Le courriel d’un autre compte est refusé ; le courriel initial reste inchangé. | Réussi |
| Jeton CSRF invalide | L’enregistrement est refusé avec le message « Session du formulaire invalide. Rechargez la page. ». | Réussi |
| Réouverture après refus CSRF | Une nouvelle ouverture du formulaire permet de sauvegarder normalement avec un jeton valide. | Réussi |
| Accès sans connexion | Après déconnexion, /account/edit redirige vers /login. | Réussi |
| Affichage mobile à 375 px | Les champs et les actions restent dans la largeur de la page ; aucun élément n’est visuellement coupé. | Réussi |
| Navigation au clavier | Tab permet d’atteindre les champs, Enregistrer et Annuler ; le focus noir est visible et Shift+Tab permet de revenir en arrière. | Réussi |
| Modification du courriel | Une nouvelle adresse disponible est enregistrée et affichée sur la page du compte ; l’adresse initiale est ensuite rétablie. | Réussi |
| Ville inexistante | Un identifiant de ville inexistant, ajouté via DevTools, est refusé par le serveur avec un message explicite. | Réussi |
| Prénom trop long | Après retrait de maxlength dans DevTools, un prénom de 101 caractères est refusé par le serveur. | Réussi |
| Format du courriel invalide | Après remplacement du type email par text dans DevTools, la valeur « bonjour » est refusée par le serveur. | Réussi |
| Message de validation en français | Un prénom composé d’espaces est refusé avec un message en français. | Réussi |
| Paramètre user_id ajouté au formulaire | Un user_id inexistant est ignoré ; la modification concerne le compte connecté Élodie. | Réussi |
| Accès au profil d’un autre utilisateur | Sous Élodie, les paramètres user_id=3 et id=3 dans l’URL affichent toujours le profil d’Élodie. | Réussi |
| Modification avec l’identifiant d’un autre utilisateur | Les champs POST user_id=3 et id=3 ne changent pas le compte ciblé : seul le profil d’Élodie est modifié. Après connexion sous Hugo, le code postal de test n’apparaît pas dans son profil. | Réussi |
## T20 — Liste et détails des commandes

L’implémentation de Bernard, issue du commit 8b55098, a été reprise
par cherry-pick dans le commit bcee3c3.

Données de test locales : Produit test T20, prix unitaire de 4,50 $,
commandé en quantité 2 par Élodie. Commande no 1.

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Liste vide | Le message « Aucune commande à afficher. » apparaît avant la création d’une commande. | Réussi |
| Commande du client connecté | La commande créée par Élodie apparaît dans sa liste avec son numéro, sa date et le statut pending. | Réussi |
| Détails et total | Le produit, la quantité 2, le prix unitaire de 4,50 $, le sous-total et le total de 9,00 $ sont affichés. | Réussi |
| Accès depuis un autre compte | Hugo ouvrant la commande no 1 est redirigé vers sa liste vide, sans affichage des détails. | Réussi |
| Accès sans connexion | L’accès aux détails sans session affiche la page de connexion. | Réussi |
| Commande inexistante | L’identifiant 2147483647 redirige vers la liste des commandes. | Réussi |
| Identifiant invalide | La valeur bonjour redirige vers la liste des commandes. | Réussi |
| Affichage mobile à 375 px | La table défile horizontalement dans son bloc ; un espacement sépare la table du lien de retour. | Réussi |
| Navigation au clavier sur ordinateur | Tab place le focus sur la région du tableau, puis sur le lien Retour aux commandes ; Shift+Tab revient au tableau. Le contour est visible. | Réussi |

## T22 — Validation JavaScript et visibilité des mots de passe

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Visibilité du mot de passe à la connexion | Le bouton affiche puis masque le mot de passe ; son libellé est actualisé. | Réussi |
| Visibilité des mots de passe à l’inscription | Les deux boutons fonctionnent indépendamment, chacun sur son champ. | Réussi |
| Confirmation différente | Deux mots de passe différents déclenchent le message « Les mots de passe ne correspondent pas. » lors de reportValidity(). | Réussi |
| Confirmation corrigée | Après saisie de deux mots de passe identiques, reportValidity() retourne true et le message disparaît. | Réussi |
| Courriel déjà utilisé — API | La saisie de camille.client@example.com affiche « Ce courriel est déjà utilisé. ». | Réussi |
| Courriel disponible — API | Une adresse de test disponible affiche « Ce courriel est disponible. ». | Réussi |
| Format du courriel invalide | La valeur bonjour efface le message précédent ; reportValidity() retourne false avec une indication du navigateur. | Réussi |
| Erreur réseau | En mode Offline, un message indique que la vérification est indisponible et sera effectuée à l’envoi. | Réussi |
| Reprise du réseau | Après retour à No throttling et nouvelle saisie, la vérification API fonctionne de nouveau. | Réussi |
| Inscription sans JavaScript | Les boutons de visibilité sont masqués. Le serveur refuse un courriel déjà utilisé et conserve le prénom, le nom et le courriel saisis. | Réussi |
| Réactivation de JavaScript | Après réactivation et actualisation, les boutons de visibilité réapparaissent. | Réussi |

Les essais de confirmation ont utilisé reportValidity() sans envoyer
le formulaire ni créer de compte.

La disponibilité du courriel est vérifiée progressivement par API.
Le contrôle définitif reste effectué par le serveur à l’envoi.
La vérification sur la version intégrée et sur WebDev reste à réaliser.
| Après réactivation et actualisation, les boutons de visibilité réapparaissent. | Réussi |

## T23 — Protection de la gestion des commandes

Compte propriétaire supplémentaire créé uniquement en local :
owner.t23@example.com.

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Accès sous un compte client | L’accès à /owner/orders est refusé avec un message réservé aux propriétaires et administrateurs. | Réussi |
| Accès sans connexion | /owner/orders redirige vers /login. | Réussi |
| Consultation par le propriétaire concerné | Alex voit la commande du produit de sa crèmerie. | Réussi |
| Modification autorisée | Alex confirme la commande ; le statut devient confirmed. | Réussi |
| Jeton CSRF invalide | La modification est refusée ; après réouverture, le statut reste confirmed. | Réussi |
| Statut invalide | La valeur invalid-status est refusée avec un message explicite. | Réussi |
| Liste d’un autre propriétaire | Le compte owner.t23@example.com ne voit aucune commande reçue. | Réussi |
| Requête avec un jeton invalide | Sous le second propriétaire, la requête POST reçoit HTTP 403 et un message de session invalide. | Réussi |
| Modification d’une commande étrangère | Avec un jeton valide, le second propriétaire reçoit HTTP 403 et « Commande inaccessible. ». Une connexion ultérieure sous Alex confirme que le statut est resté confirmed. | Réussi |
| Parcours administrateur | Le compte local admin.t23@example.com voit les deux commandes et confirme une commande initialement pending. Le statut devient confirmed. | Réussi |
Le formulaire actuel crée une commande pour un seul produit.
Le scénario d’une commande contenant des produits de plusieurs
propriétaires n’est pas proposé par l’interface et n’a pas été testé.
Ces résultats ne constituent pas une validation complète de T23

### T23 — Sécurisation de la création des commandes

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Commande valide | Une quantité de 3 au prix unitaire de 4,50 $ produit un sous-total de 13,50 $. | Réussi |
| Quantité nulle | Après modification dans DevTools, la quantité 0 est refusée par le serveur ; aucune commande supplémentaire n’apparaît. | Réussi |
| Jeton CSRF invalide | Le serveur refuse l’enregistrement avec un message explicite. | Réussi |
| Produit inexistant | Un identifiant de produit inexistant est refusé avec « Produit introuvable. » ; le nombre de commandes reste inchangé. | Réussi |
### T23 — Affichage mobile et navigation au clavier

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Connexion à 375 px | Les champs, boutons et liens restent visibles, sans débordement horizontal. | Réussi |
| Clavier — connexion | Tab et Shift+Tab permettent de parcourir les éléments interactifs avec un focus visible. | Réussi |
| Inscription à 375 px | Tous les champs et boutons restent dans la largeur de la page, sans défilement horizontal. | Réussi |
| Clavier — inscription | Les champs, boutons et liens sont accessibles avec un focus visible. | Réussi |
| Commandes reçues à 375 px | Les boutons se répartissent sur deux colonnes avec des espacements, sans débordement horizontal. | Réussi |
| Clavier — commandes reçues | Tab et Shift+Tab permettent de parcourir les boutons de statut avec un focus visible. | Réussi |
## T26 — Tri par proximité

Coordonnées fictives utilisées uniquement pour les essais locaux :
- Crèmerie Démo Photos : 45.50, -73.57.
- Crèmerie Démo Sans Photo : 46.50, -73.57.

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Conservation des coordonnées | Après enregistrement et réouverture du formulaire, les deux valeurs sont conservées. | Réussi |
| Coordonnées incomplètes | Une latitude sans longitude est refusée avec un message explicite. | Réussi |
| Géolocalisation indisponible | Un message indique que la position est indisponible et propose le tri A à Z. | Réussi |
| Tri par distance | Après autorisation de la localisation, les distances sont affichées en kilomètres à vol d’oiseau et triées par ordre croissant. | Réussi |
| Coordonnées absentes | Les crèmeries sans coordonnées apparaissent après celles dont la distance est connue, avec « Distance indisponible ». | Réussi |
| Filtre et proximité | La recherche Démo conserve deux résultats triés par distance. | Réussi |
| Réinitialisation | Le tri alphabétique est rétabli et les distances disparaissent. | Réussi |
| Actualisation | Le filtre, le tri par proximité et les distances sont rétablis après F5. | Réussi |
| Historique du navigateur | Après réinitialisation, Retour restaure le filtre et le tri par proximité. | Réussi |

Dans la version locale initiale testée, la distance était calculée
côté navigateur, sans transmission de la position à l’API.
La version combinée décrite ci-dessous utilise maintenant un calcul SQL.
Les coordonnées fictives ne représentent pas les adresses des établissements.
La validation sur la version intégrée et sur WebDev reste à effectuer.
## Installation — Données de démonstration du Sprint 3

Les scripts SQL ont été importés dans une base locale séparée,
sans modifier la base utilisée pour les essais précédents.

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Importation des scripts SQL | La structure et les données de démonstration sont importées dans la base de vérification. | Réussi |
| Commande de démonstration | La commande DEMO-SPRINT3-001 appartient à camille.client@example.com et contient 2 unités à 4,50 $, soit 9,00 $. | Réussi |

Cette vérification porte sur l’importation SQL et les données obtenues.
Elle ne constitue pas encore un test complet de l’application
sur une installation neuve.
## WebDev — Vérifications du 16 décembre 2026

Navigateur : Microsoft Edge.
Compte client : client1@yahoo.com.

| Vérification | Résultat observé | Statut |
| --- | --- | --- |
| Connexion client | Le compte client1 accède à son profil. | Réussi |
| Changement de thème | Le thème clair/sombre change et les textes restent lisibles. | Réussi |
| Conservation du thème | Le choix est conservé après actualisation. | Réussi |
| Ajout aux favoris | Le bouton devient Retirer des favoris et un message confirme l’ajout. | Réussi |
| Persistance du favori | La crèmerie apparaît dans Mes favoris. | Réussi |
| Retrait du favori | Après retrait, la crèmerie disparaît de Mes favoris. | Réussi |
| Publication d’un avis | Un avis de test noté 4/5 est ajouté sans rechargement complet. | Réussi |
| Persistance de l’avis | L’avis reste présent après actualisation. | Réussi |
| Refus d’un second avis | Un message indique qu’un avis a déjà été publié ; aucun doublon n’apparaît. | Réussi |
| Moyenne des avis | Cone Blueut affiche 4,0/5 pour un avis. | Réussi |
| Tri par proximité | L’option Les plus proches est absente du menu après actualisation. | Non validé |

Ces résultats concernent la version hébergée observée.
Ils ne constituent pas encore une validation complète du Sprint 3.

## Vérifications restant à effectuer

- Vérifier les limites de longueur et les autres formats invalides.
- Effectuer les vérifications sur la version intégrée, puis sur WebDev.


## Version combinée préparée le 17 décembre 2026

Sources : docs/sprint-3-webdev (02120f0) et
fusion/merge-sprint-3 (d1c6669).

Conservation des fonctionnalités de profil, validation JavaScript,
checkEmail, contrôles de rôle et de propriété, CSRF, transaction des
commandes, navigation clavier et espacements mobiles.
Intégration du thème et des scripts commentés de favoris/avis de Bernard.
La proximité utilise désormais la position autorisée transmise à l’API,
une validation des plages et un calcul Haversine SQL avec paramètres
 distincts. Les établissements sans coordonnées restent en fin de liste.
Les villes sont associées par code de province, sans identifiants fixes.

Les essais historiques ci-dessus restent associés à leurs versions et
 environnements respectifs. Ils ne sont pas présentés comme des essais
 exécutés sur la version combinée. Le contrôle final dans l’environnement
Windows/MySQL et sur WebDev reste à consigner après application.

### Contrôles de préparation de la version combinée

- Syntaxe PHP : 31 fichiers hors vues, vérifiés avec PHP 8.5 WebAssembly
  et un analyseur configuré pour la grammaire PHP 8.2.
- Syntaxe Twig : 23 modèles analysés avec Twig 3.30.
- Syntaxe JavaScript : tous les fichiers contrôlés avec Node.js.
- Essais DOM simulés : demande de position, paramètres API, filtres,
  réinitialisation, historique, restauration de ville, thème, mots de
  passe et refus de géolocalisation vérifiés.
- Validation des coordonnées : 9 cas, dont zéro, limites, valeurs
  hors limites, tableau et valeurs manquantes.
- Recherche SQL : 9 assertions sur SQLite avec fonctions mathématiques
  enregistrées (distance nulle, environ 111,2 km pour un degré,
  filtres, ordre alphabétique, coordonnées absentes et invalides).
  Cet essai ne remplace pas l’exécution du SQL sur MySQL.
- Les fichiers du profil, de la protection et de la transaction des
  commandes et de la validation des mots de passe sont conservés à
  l’identique par rapport à l’archive source de Dmytro.

Limites : pas de validation de cette version combinée sur la base MySQL
Windows ni sur WebDev dans cet environnement. Un contrôle final court
reste nécessaire avant de déclarer cette archive entièrement validée.
