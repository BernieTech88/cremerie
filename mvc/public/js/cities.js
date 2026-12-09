const provinceSelect = document.querySelector("#shop-province");
const citySelect = document.querySelector("#shop-city");
const citiesStatus = document.querySelector("#cities-status");

if (provinceSelect && citySelect && citiesStatus) {
    let currentRequest = 0;

    function clearCities(message) {
        const option = document.createElement("option");
        option.value = "";
        option.textContent = message;

        citySelect.replaceChildren(option);
    }

    async function loadCities(selectedCity = "") {
        const requestId = ++currentRequest;
        const provinceId = provinceSelect.value;

        clearCities("Sélectionnez une ville");
        citiesStatus.textContent = "";

        if (!provinceId) {
            clearCities("Sélectionnez d’abord une province");
            return;
        }

        citiesStatus.textContent = "Chargement des villes…";

        try {
            const apiUrl = new URL(
                "../api/cities",
                provinceSelect.form.action
            );

            const response = await fetch(apiUrl, {
                method: "POST",
                body: new URLSearchParams({
                    province_id: provinceId
                })
            });

            if (!response.ok) {
                throw new Error("Erreur de chargement");
            }

            const data = await response.json();

            // Une réponse ancienne ne doit pas remplacer le nouveau choix.
            if (requestId !== currentRequest) {
                return;
            }

            for (const city of data.cities) {
                const option = document.createElement("option");

                option.value = city.id;
                option.textContent = city.name;
                option.selected = String(city.id) === selectedCity;

                citySelect.append(option);
            }

            if (data.cities.length === 0) {
                clearCities("Aucune ville disponible");
                citiesStatus.textContent =
                    "Aucune ville disponible pour cette province.";
            } else {
                citiesStatus.textContent =
                    `${data.cities.length} ville(s) disponible(s).`;
            }
        } catch (error) {
            if (requestId !== currentRequest) {
                return;
            }

            clearCities("Chargement impossible");
            citiesStatus.textContent =
                "Impossible de charger les villes. " +
                "Sélectionnez à nouveau la province pour réessayer.";
        }
    }

    provinceSelect.addEventListener("change", function () {
        loadCities();
    });

    // Conserver la ville si la page revient avec des erreurs de formulaire.
    loadCities(citySelect.value);
}