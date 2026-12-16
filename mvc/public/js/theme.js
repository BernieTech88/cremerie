/**
 * Gestion du thème clair / sombre.
 * Le choix est sauvegardé dans localStorage.
 */

(function () {
    const STORAGE_KEY = "theme";
    const toggle = document.getElementById("theme-toggle");

    // 1. Applique le thème sauvegardé dès le chargement
    const saved = localStorage.getItem(STORAGE_KEY);

    if (saved === "dark") {
        document.documentElement.setAttribute("data-theme", "dark");
    }

    if (!toggle) return;

    // 2. Met à jour l'icône selon le thème actif
    function updateIcon() {
        const isDark =
            document.documentElement.getAttribute("data-theme") === "dark";
        toggle.textContent = isDark ? "☀️" : "🌙";
        toggle.setAttribute("aria-pressed", String(isDark));
    }

    updateIcon();

    // 3. Bascule au clic
    toggle.addEventListener("click", function () {
        const isDark =
            document.documentElement.getAttribute("data-theme") === "dark";

        if (isDark) {
            document.documentElement.removeAttribute("data-theme");
            localStorage.setItem(STORAGE_KEY, "light");
        } else {
            document.documentElement.setAttribute("data-theme", "dark");
            localStorage.setItem(STORAGE_KEY, "dark");
        }

        updateIcon();
    });
})();