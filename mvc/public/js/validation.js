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