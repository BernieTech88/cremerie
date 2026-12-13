const form = document.querySelector("#shop-filters");
const results = document.querySelector("#shop-results");

if (form && results) {
    const status = results.querySelector('[role="status"]');
    const tbody = results.querySelector("tbody");
    const resetLink = form.querySelector("a");
    let currentRequest = 0;
        let userPosition = null;

    function getUserPosition() {
        if (userPosition) {
            return Promise.resolve(userPosition);
        }

        return new Promise((resolve, reject) => {
            if (!navigator.geolocation) {
                reject(new Error(
                    "La géolocalisation n’est pas disponible dans ce navigateur."
                ));
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    userPosition = {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                    };
                    resolve(userPosition);
                },
                () => reject(new Error(
                    "Position indisponible. Autorisez la localisation ou choisissez A à Z."
                )),
                { timeout: 10000, maximumAge: 60000 }
            );
        });
    }

    function distanceFromUser(shop, position) {
        const latitude = Number(shop.latitude);
        const longitude = Number(shop.longitude);

        if (
            shop.latitude == null || shop.latitude === ""
            || shop.longitude == null || shop.longitude === ""
            || !Number.isFinite(latitude)
            || !Number.isFinite(longitude)
            || Math.abs(latitude) > 90
            || Math.abs(longitude) > 180
        ) {
            return Infinity;
        }

        const radians = (degrees) => degrees * Math.PI / 180;
        const deltaLatitude = radians(latitude - position.latitude);
        const deltaLongitude = radians(longitude - position.longitude);

        const a = Math.sin(deltaLatitude / 2) ** 2
            + Math.cos(radians(position.latitude))
            * Math.cos(radians(latitude))
            * Math.sin(deltaLongitude / 2) ** 2;

        return 6371 * 2 * Math.asin(Math.sqrt(
            Math.min(1, Math.max(0, a))
        ));
    }

    const proximityOption = document.getElementById("sort-proximity");

    if (proximityOption && navigator.geolocation) {
        proximityOption.hidden = false;
        proximityOption.disabled = false;
    }

    async function searchShops(updateHistory = true) {
        const requestId = ++currentRequest;
        const params = new URLSearchParams(new FormData(form));
        const apiUrl = new URL("api/search", form.action);
        apiUrl.search = params.toString();

        status.textContent = "Recherche en cours…";

                try {
            const byProximity = params.get("sort") === "proximity";
            let position = null;

            if (byProximity) {
                status.textContent = "Localisation en cours…";
                position = await getUserPosition();

                if (requestId !== currentRequest) {
                    return;
                }
            }

            const response = await fetch(apiUrl);

            if (!response.ok) {
                throw new Error("Erreur de recherche");
            }

            const data = await response.json();

            // Ignorer une ancienne réponse si une autre recherche a commencé.
            if (requestId !== currentRequest) {
                return;
            }
            if (byProximity) {
                data.shops.sort((first, second) => {
                    const firstDistance = distanceFromUser(first, position);
                    const secondDistance = distanceFromUser(second, position);

                    if (firstDistance < secondDistance) return -1;
                    if (firstDistance > secondDistance) return 1;

                    return first.name.localeCompare(second.name, "fr")
                        || Number(first.id) - Number(second.id);
                });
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

                    if (byProximity && row.children.length === 0) {
                        const distance = distanceFromUser(shop, position);
                        const distanceText = Number.isFinite(distance)
                            ? `${distance.toLocaleString("fr-CA", {
                                maximumFractionDigits: 1,
                            })} km à vol d’oiseau`
                            : "Distance indisponible";

                        const details = document.createElement("small");
                        details.textContent = distanceText;

                        cell.append(document.createElement("br"), details);
                    }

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
                error.message || "Recherche impossible. Veuillez réessayer.";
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
        const requestedSort = params.get("sort");
        form.elements.sort.value =
            ["asc", "desc", "proximity"].includes(requestedSort)
                ? requestedSort
                : "asc";

               searchShops(false);
    });

    const initialParams = new URLSearchParams(window.location.search);

    if (
        initialParams.get("sort") === "proximity"
        && proximityOption
        && !proximityOption.disabled
    ) {
        form.elements.sort.value = "proximity";
        searchShops(false);
    }
}