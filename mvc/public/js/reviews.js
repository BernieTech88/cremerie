/**
 * Gestion du formulaire d'ajout d'avis.
 *
 * Ce script intercepte la soumission du formulaire #review-form
 * pour envoyer une requête POST à /api/review sans recharger la page.
 *
 * Réponse JSON attendue du serveur :
 * {
 *     "message": "Texte de confirmation",
 *     "reviews": [ { first_name, rating, comment, created_at }, ... ],
 *     "averageRating": 4.5
 * }
 */

const reviewForm = document.querySelector("#review-form");

if (reviewForm) {
    // On récupère les éléments clés de l'interface
    const button = reviewForm.querySelector('button[type="submit"]');
    const status = document.querySelector("#review-status");
    const list = document.querySelector("#review-list");
    const summary = document.querySelector(".shop-detail__rating");

    // On écoute l'événement de soumission du formulaire
    reviewForm.addEventListener("submit", async (event) => {
        // 1. On empêche le comportement par défaut (rechargement de la page)
        event.preventDefault();

        // 2. Sécurité : si le bouton est déjà désactivé, on ne fait rien
        if (button.disabled) return;

        // 3. On désactive le bouton pendant la requête et on vide le message
        button.disabled = true;
        status.textContent = "";

        try {
            // 4. Envoi de la requête vers l'URL du formulaire (/api/review)
            const response = await fetch(reviewForm.action, {
                method: "POST",
                headers: {
                    // On demande explicitement une réponse JSON
                    Accept: "application/json"
                },
                // FormData envoie automatiquement les champs (shop_id, rating, comment)
                body: new FormData(reviewForm)
            });

            // 5. On lit la réponse au format JSON
            const data = await response.json();

            // 6. Si le serveur renvoie une erreur (403, 409, 422...),
            //    on affiche le message d'erreur et on arrête là
            if (!response.ok) {
                status.textContent =
                    data.error || "Impossible d’ajouter votre avis.";
                return;
            }

            // 7. On vérifie que la réponse contient bien les données attendues
            if (
                !Array.isArray(data.reviews)
                || typeof data.averageRating !== "number"
            ) {
                throw new Error("Réponse du serveur invalide.");
            }

            // 8. On reconstruit la liste complète des avis dans un fragment
            //    (DocumentFragment évite de modifier le DOM à chaque itération)
            const fragment = document.createDocumentFragment();

            for (const review of data.reviews) {
                // Création de la carte d'avis
                const article = document.createElement("article");
                article.className = "shop-review";

                // Nom de l'auteur
                const author = document.createElement("h3");
                author.textContent = review.first_name;

                // Note
                const rating = document.createElement("p");
                rating.textContent = `Note : ${review.rating}/5`;

                article.append(author, rating);

                // Commentaire (affiché uniquement s'il existe)
                if (review.comment) {
                    const comment = document.createElement("p");
                    comment.textContent = review.comment;
                    article.append(comment);
                }

                // Date de création (formatée en DD/MM/YYYY)
                const dateLine = document.createElement("p");
                const time = document.createElement("time");
                const datePart = review.created_at.slice(0, 10);
                const [year, month, day] = datePart.split("-");

                time.dateTime = datePart;
                time.textContent = `${day}/${month}/${year}`;

                dateLine.append(time);
                article.append(dateLine);
                fragment.append(article);
            }

            // 9. On remplace le contenu de la liste par les nouveaux avis
            list.replaceChildren(fragment);

            // 10. On met à jour la note moyenne et le nombre d'avis
            //     (formaté à la canadienne-française : 4,5)
            const average = data.averageRating.toLocaleString("fr-CA", {
                minimumFractionDigits: 1,
                maximumFractionDigits: 1
            });

            summary.textContent =
                `Note moyenne : ${average}/5 — ${data.reviews.length} avis`;

            // 11. On vide le formulaire et on affiche le message de confirmation
            reviewForm.reset();
            status.textContent = data.message;

        } catch (error) {
            // 12. En cas d'erreur (réseau, serveur, JSON invalide...),
            //     on informe l'utilisateur sans casser l'interface
            status.textContent =
                "Impossible de confirmer l’enregistrement. " +
                "Actualisez la page pour vérifier les avis avant de réessayer.";
        } finally {
            // 13. Quoi qu'il arrive, on réactive le bouton à la fin
            button.disabled = false;
        }
    });
}
