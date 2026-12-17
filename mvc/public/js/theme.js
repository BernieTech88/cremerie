/**
 * Gestion du thème clair / sombre.
 * Le choix est sauvegardé dans localStorage.
 */

(function () {
    const STORAGE_KEY = "theme";
    const toggle = document.getElementById("theme-toggle");

    // 1. Applique le thème sauvegardé dès le chargement
    let saved = null;
    try { saved = localStorage.getItem(STORAGE_KEY); } catch (error) {}
    if (saved === null && window.matchMedia?.("(prefers-color-scheme: dark)").matches) {
        saved = "dark";
    }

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
    toggle.hidden = false;

    // 3. Bascule au clic
    toggle.addEventListener("click", function () {
        const isDark =
            document.documentElement.getAttribute("data-theme") === "dark";

        if (isDark) {
            document.documentElement.removeAttribute("data-theme");
            try { localStorage.setItem(STORAGE_KEY, "light"); } catch (error) {}
        } else {
            document.documentElement.setAttribute("data-theme", "dark");
            try { localStorage.setItem(STORAGE_KEY, "dark"); } catch (error) {}
        }

        updateIcon();
    });
})();
