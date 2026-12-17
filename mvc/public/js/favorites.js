/**
 * Gestion du bouton "Ajouter / Retirer des favoris".
 *
 * Ce script intercepte la soumission du formulaire #favorite-form
 * pour envoyer une requête POST à /api/favorite sans recharger la page.
 *
 * Réponse JSON attendue du serveur :
 * {
 *     "isFavorite": true | false,
 *     "message": "Texte de confirmation"
 * }
 */

const favoriteForm = document.querySelector("#favorite-form");

if (favoriteForm) {
    // On récupère les éléments clés de l'interface
    const button = favoriteForm.querySelector('button[type="submit"]');
    const status = document.querySelector("#favorite-status");

    // On écoute l'événement de soumission du formulaire
    favoriteForm.addEventListener("submit", async (event) => {
        // 1. On empêche le comportement par défaut (rechargement de la page)
        event.preventDefault();

        // 2. Sécurité : si le bouton est déjà désactivé, on ne fait rien
        //    (évite les doubles clics / doubles requêtes)
        if (button.disabled) return;

        // 3. On désactive le bouton pendant la requête et on vide le message
        button.disabled = true;
        status.textContent = "";

        try {
            // 4. Envoi de la requête vers l'URL du formulaire (/api/favorite)
            const response = await fetch(favoriteForm.action, {
                method: "POST",
                headers: {
                    // On demande explicitement une réponse JSON
                    Accept: "application/json"
                },
                // FormData envoie automatiquement les champs (dont shop_id)
                body: new FormData(favoriteForm)
            });

            // 5. On lit la réponse au format JSON
            const data = await response.json();

            // 6. Si le serveur renvoie une erreur (400, 401, 409...),
            //    on affiche le message d'erreur et on arrête là
            if (!response.ok) {
                throw new Error(
                    data.error || "Impossible de modifier les favoris."
                );
            }

            // 7. On vérifie que la réponse a bien le format attendu
            if (typeof data.isFavorite !== "boolean") {
                throw new Error("Réponse du serveur invalide.");
            }

            // 8. Mise à jour de l'apparence du bouton selon le nouvel état
            button.textContent = data.isFavorite
                ? "Retirer des favoris"
                : "Ajouter aux favoris";

            // 9. Mise à jour de l'accessibilité (lecteurs d'écran)
            button.setAttribute(
                "aria-pressed",
                String(data.isFavorite)
            );

            // 10. On affiche le message de confirmation envoyé par le serveur
            //     (ex: "Crèmerie ajoutée aux favoris." ou "Crèmerie retirée des favoris.")
            status.textContent = data.message;

        } catch (error) {
            // 11. En cas d'erreur (réseau, serveur, JSON invalide...),
            //     on informe l'utilisateur sans casser l'interface
            status.textContent =
                "Impossible de confirmer la modification. " +
                "Actualisez la page pour vérifier vos favoris.";
        } finally {
            // 12. Quoi qu'il arrive, on réactive le bouton à la fin
            button.disabled = false;
        }
    });
}
