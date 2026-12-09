const favoriteForm = document.querySelector("#favorite-form");

if (favoriteForm) {
    const button = favoriteForm.querySelector('button[type="submit"]');
    const status = document.querySelector("#favorite-status");

    favoriteForm.addEventListener("submit", async (event) => {
        event.preventDefault();

        if (button.disabled) return;

        button.disabled = true;
        status.textContent = "";

        try {
            const response = await fetch(favoriteForm.action, {
                method: "POST",
                headers: {
                    Accept: "application/json"
                },
                body: new FormData(favoriteForm)
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.error || "Impossible de modifier les favoris."
                );
            }

            if (typeof data.isFavorite !== "boolean") {
                throw new Error("Réponse du serveur invalide.");
            }

            button.textContent = data.isFavorite
                ? "Retirer des favoris"
                : "Ajouter aux favoris";

            button.setAttribute(
                "aria-pressed",
                String(data.isFavorite)
            );

            status.textContent = data.message;
        } catch (error) {
            status.textContent =
                "Impossible de confirmer la modification. " +
                "Actualisez la page pour vérifier vos favoris.";
        } finally {
            button.disabled = false;
        }
    });
}