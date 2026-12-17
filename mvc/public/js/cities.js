/**
 * Gestion dynamique du chargement des villes en fonction de la province sélectionnée.
 *
 * Ce script fonctionne sur deux types de pages :
 * 1. L'annuaire des crèmeries (/shops) → IDs : #province et #city
 * 2. Les formulaires de création / édition de crèmerie → IDs : #shop-province et #shop-city
 *
 * Il interroge l'API POST /api/cities avec l'ID de la province,
 * puis remplit la liste des villes correspondantes.
 */

// On cible les éléments en gérant les deux variantes d'IDs
const provinceSelect =
    document.querySelector("#shop-province") ||
    document.querySelector("#province");

const citySelect =
    document.querySelector("#shop-city") ||
    document.querySelector("#city");

const citiesStatus = document.querySelector("#cities-status");

if (provinceSelect && citySelect) {

    // Compteur pour éviter qu'une réponse réseau ancienne ne remplace une plus récente
    let currentRequest = 0;

    /**
     * Vide la liste des villes et affiche un message par défaut.
     */
    function clearCities(message) {
        const option = document.createElement("option");
        option.value = "";
        option.textContent = message;

        citySelect.replaceChildren(option);
    }

    /**
     * Charge les villes de la province sélectionnée.
     * @param {string} selectedCity - ID de la ville à présélectionner (optionnel)
     */
    async function loadCities(selectedCity = "") {
        const requestId = ++currentRequest;
        const provinceId = provinceSelect.value;

        clearCities("Sélectionnez une ville");
        if (citiesStatus) citiesStatus.textContent = "";

        // Aucune province sélectionnée : on arrête
        if (!provinceId) {
            clearCities("Sélectionnez d’abord une province");
            return;
        }

        if (citiesStatus) citiesStatus.textContent = "Chargement des villes…";

        try {
            // Appel à l'API des villes
            const response = await fetch("/api/cities", {
                method: "POST",
                body: new URLSearchParams({
                    province_id: provinceId
                })
            });

            if (!response.ok) {
                throw new Error("Erreur de chargement");
            }

            const data = await response.json();

            // Si une autre requête a été lancée entre-temps, on ignore cette réponse
            if (requestId !== currentRequest) {
                return;
            }

            // On reconstruit la liste des villes
            clearCities("Sélectionnez une ville");

            for (const city of data.cities) {
                const option = document.createElement("option");

                option.value = city.id;
                option.textContent = city.name;
                option.selected = String(city.id) === selectedCity;

                citySelect.append(option);
            }

            // Message de statut
            if (data.cities.length === 0) {
                clearCities("Aucune ville disponible");
                if (citiesStatus) {
                    citiesStatus.textContent =
                        "Aucune ville disponible pour cette province.";
                }
            } else if (citiesStatus) {
                citiesStatus.textContent =
                    `${data.cities.length} ville(s) disponible(s).`;
            }
        } catch (error) {
            if (requestId !== currentRequest) {
                return;
            }

            clearCities("Chargement impossible");
            if (citiesStatus) {
                citiesStatus.textContent =
                    "Impossible de charger les villes. " +
                    "Sélectionnez à nouveau la province pour réessayer.";
            }
        }
    }

    // Recharger les villes à chaque changement de province
    provinceSelect.addEventListener("change", function () {
        loadCities();
    });

    // Si une province est déjà sélectionnée au chargement de la page
    // (ex: retour sur la page après une erreur de formulaire),
    // on recharge ses villes en conservant la ville sélectionnée.
    if (provinceSelect.value) {
        loadCities(citySelect.value);
    }
}