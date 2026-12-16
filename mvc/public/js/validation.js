// Afficher ou masquer les mots de passe.
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.dataset.passwordToggle);

    if (!input || input.type !== 'password') {
        return;
    }

    const hiddenLabel = button.textContent.trim();
    const visibleLabel = hiddenLabel.replace(/^Afficher/, 'Masquer');

    button.addEventListener('click', () => {
        const showPassword = input.type === 'password';

        input.type = showPassword ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(showPassword));
        button.textContent = showPassword ? visibleLabel : hiddenLabel;
    });

    button.hidden = false;
});
// Vérifier la confirmation du mot de passe à l’inscription.
const registerPassword = document.getElementById('register-password');
const registerConfirmation = document.getElementById(
    'register-password-confirm'
);

if (registerPassword && registerConfirmation) {
    const checkPasswordConfirmation = () => {
        const different = registerConfirmation.value !== ''
            && registerPassword.value !== registerConfirmation.value;

        registerConfirmation.setCustomValidity(
            different ? 'Les mots de passe ne correspondent pas.' : ''
        );
    };

    registerPassword.addEventListener('input', checkPasswordConfirmation);
    registerConfirmation.addEventListener('input', checkPasswordConfirmation);

    checkPasswordConfirmation();
}
// Vérifier le courriel après une courte pause dans la saisie.
const registerEmail = document.getElementById('register-email');
const emailStatus = document.getElementById('register-email-status');

if (registerEmail && emailStatus) {
    let timer;
    let controller;
    let requestVersion = 0;

    const checkEmail = async (version, email) => {
        controller = new AbortController();

        emailStatus.textContent = 'Vérification du courriel…';

        try {
            const response = await fetch(
                registerEmail.dataset.checkEmailUrl,
                {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                    },
                    body: new URLSearchParams({ email }),
                    signal: controller.signal,
                }
            );

            const result = await response.json();

            if (version !== requestVersion) {
                return;
            }

            if (!response.ok) {
                throw new Error(
                    result.error || 'Vérification impossible.'
                );
            }

            if (
                typeof result.available !== 'boolean'
                || typeof result.message !== 'string'
            ) {
                throw new Error('Réponse du serveur invalide.');
            }

            emailStatus.textContent = result.message;
            registerEmail.setCustomValidity(
                result.available ? '' : result.message
            );
        } catch (error) {
            if (
                error.name === 'AbortError'
                || version !== requestVersion
            ) {
                return;
            }

            registerEmail.setCustomValidity('');
            emailStatus.textContent =
                'Vérification indisponible. Le courriel sera vérifié à l’envoi.';
        }
    };

    registerEmail.addEventListener('input', () => {
        clearTimeout(timer);
        controller?.abort();

        const version = ++requestVersion;

        registerEmail.setCustomValidity('');
        emailStatus.textContent = '';

        if (
            registerEmail.value.trim() === ''
            || !registerEmail.validity.valid
        ) {
            return;
        }

        const email = registerEmail.value.trim();

        timer = setTimeout(() => {
            checkEmail(version, email);
        }, 500);
    });
}