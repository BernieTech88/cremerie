const form = document.querySelector("#shop-filters");
const results = document.querySelector("#shop-results");

if (form && results) {
    const status = results.querySelector('[role="status"]');
    const tbody = results.querySelector("tbody");
    const resetLink = form.querySelector("a");
    let currentRequest = 0;

    async function searchShops(updateHistory = true) {
        const requestId = ++currentRequest;
        const params = new URLSearchParams(new FormData(form));
        const apiUrl = new URL("api/search", form.action);
        apiUrl.search = params.toString();

        status.textContent = "Recherche en cours…";

        try {
            const response = await fetch(apiUrl);

            if (!response.ok) {
                throw new Error("Erreur de recherche");
            }

            const data = await response.json();

            // Ignorer une ancienne réponse si une autre recherche a commencé.
            if (requestId !== currentRequest) {
                return;
            }

            tbody.replaceChildren();

            for (const shop of data.shops) {
                const row = document.createElement("tr");

                for (const value of [
                    shop.name,
                    shop.city_name,
                    shop.province_name,
                    shop.address
                ]) {
                    const cell = document.createElement("td");
                    cell.textContent = value ?? "";
                    row.append(cell);
                }

                const cell = document.createElement("td");
                const link = document.createElement("a");
                const detailUrl = new URL("shop/show", form.action);

                detailUrl.searchParams.set("id", shop.id);
                link.href = detailUrl.href;
                link.textContent = "Voir";

                cell.append(link);
                row.append(cell);
                tbody.append(row);
            }

            if (data.shops.length === 0) {
                const row = document.createElement("tr");
                const cell = document.createElement("td");

                cell.colSpan = 5;
                cell.textContent =
                    "Aucune crèmerie ne correspond à votre recherche.";

                row.append(cell);
                tbody.append(row);
            }

            status.textContent =
                `${data.shops.length} crèmerie(s) trouvée(s).`;

            if (updateHistory) {
                const pageUrl = new URL(form.action);
                pageUrl.search = params.toString();

                if (pageUrl.href !== window.location.href) {
                    history.pushState(null, "", pageUrl);
                }
            }
        } catch (error) {
            if (requestId !== currentRequest) {
                return;
            }

            status.textContent =
                "Recherche impossible. Veuillez réessayer.";
        }
    }

    form.addEventListener("submit", function (event) {
        event.preventDefault();
        searchShops();
    });

    resetLink.addEventListener("click", function (event) {
        // Conserver la possibilité d’ouvrir le lien dans un autre onglet.
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
            return;
        }

        event.preventDefault();

        form.elements.search.value = "";
        form.elements.province_id.value = "";
        form.elements.city_id.value = "";
        form.elements.sort.value = "asc";

        searchShops();
    });

    window.addEventListener("popstate", function () {
        const params = new URLSearchParams(window.location.search);

        form.elements.search.value = params.get("search") || "";
        form.elements.province_id.value = params.get("province_id") || "";
        form.elements.city_id.value = params.get("city_id") || "";
        form.elements.sort.value =
            params.get("sort") === "desc" ? "desc" : "asc";

        searchShops(false);
    });
}