const reviewForm = document.querySelector("#review-form");

if (reviewForm) {
    const button = reviewForm.querySelector('button[type="submit"]');
    const status = document.querySelector("#review-status");
    const list = document.querySelector("#review-list");
    const summary = document.querySelector(".shop-detail__rating");

    reviewForm.addEventListener("submit", async (event) => {
        event.preventDefault();

        if (button.disabled) return;

        button.disabled = true;
        status.textContent = "";

        try {
            const response = await fetch(reviewForm.action, {
                method: "POST",
                headers: {
                    Accept: "application/json"
                },
                body: new FormData(reviewForm)
            });

            const data = await response.json();

            if (!response.ok) {
                status.textContent =
                    data.error || "Impossible d’ajouter votre avis.";
                return;
            }

            if (
                !Array.isArray(data.reviews)
                || typeof data.averageRating !== "number"
            ) {
                throw new Error("Réponse du serveur invalide.");
            }

            const fragment = document.createDocumentFragment();

            for (const review of data.reviews) {
                const article = document.createElement("article");
                article.className = "shop-review";

                const author = document.createElement("h3");
                author.textContent = review.first_name;

                const rating = document.createElement("p");
                rating.textContent = `Note : ${review.rating}/5`;

                article.append(author, rating);

                if (review.comment) {
                    const comment = document.createElement("p");
                    comment.textContent = review.comment;
                    article.append(comment);
                }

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

            list.replaceChildren(fragment);

            const average = data.averageRating.toLocaleString("fr-CA", {
                minimumFractionDigits: 1,
                maximumFractionDigits: 1
            });

            summary.textContent =
                `Note moyenne : ${average}/5 — ${data.reviews.length} avis`;

            reviewForm.reset();
            status.textContent = data.message;
        } catch (error) {
            status.textContent =
                "Impossible de confirmer l’enregistrement. " +
                "Actualisez la page pour vérifier les avis avant de réessayer.";
        } finally {
            button.disabled = false;
        }
    });
}