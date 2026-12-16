/**
 * Validation côté client des formulaires d'authentification.
 * Complète la validation serveur (ne la remplace pas).
 */

document.addEventListener("DOMContentLoaded", function () {
    const forms = document.querySelectorAll("form[novalidate]");

    forms.forEach(function (form) {
        form.addEventListener("submit", function (event) {
            let valid = true;

            // 1. Champs requis
            form.querySelectorAll("[required]").forEach(function (field) {
                if (!field.value.trim()) {
                    showError(field, "Ce champ est obligatoire.");
                    valid = false;
                } else {
                    clearError(field);
                }
            });

            // 2. Format email
            const email = form.querySelector('input[type="email"]');
            if (email && email.value.trim()) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email.value.trim())) {
                    showError(email, "Adresse courriel invalide.");
                    valid = false;
                }
            }

            // 3. Confirmation du mot de passe
            const password = form.querySelector("#password");
            const confirm = form.querySelector("#password_confirm");

            if (password && confirm) {
                if (password.value !== confirm.value) {
                    showError(confirm, "Les mots de passe ne correspondent pas.");
                    valid = false;
                }

                if (password.value.length < 8) {
                    showError(password, "Le mot de passe doit contenir au moins 8 caractères.");
                    valid = false;
                }
            }

            if (!valid) {
                event.preventDefault();
                // Focus sur le premier champ en erreur
                const firstError = form.querySelector('[aria-invalid="true"]');
                if (firstError) firstError.focus();
            }
        });
    });

    // Affiche un message d'erreur sous un champ
    function showError(field, message) {
        let error = field.parentElement.querySelector(".form-error");

        if (!error) {
            error = document.createElement("span");
            error.className = "form-error";
            field.parentElement.appendChild(error);
        }

        error.textContent = message;
        field.setAttribute("aria-invalid", "true");
    }

    // Retire le message d'erreur d'un champ
    function clearError(field) {
        const error = field.parentElement.querySelector(".form-error");
        if (error) error.remove();
        field.removeAttribute("aria-invalid");
    }
});