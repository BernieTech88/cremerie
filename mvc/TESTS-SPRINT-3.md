# Vérifications du Sprint 3

## Environnement

- Environnement local : http://localhost:8000.
- Navigateur : Google Chrome.
- Branche : feature/sprint-3-profile.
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

## Vérifications restant à effectuer

- Vérifier le refus d’une ville inexistante par requête directe.
- Vérifier les limites de longueur et les autres formats invalides.
- Vérifier la modification du courriel vers une nouvelle adresse disponible.
- Vérifier les tentatives de modification du compte d’un autre utilisateur.
- Harmoniser la présentation du formulaire et les messages de validation.
- Effectuer les vérifications sur la version intégrée, puis sur WebDev.
