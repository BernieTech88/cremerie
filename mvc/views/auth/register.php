{% include 'layouts/header.php' with {'title': 'Inscription'} %}
{% set user = old|default(user|default({})) %}

<section class="auth-card" aria-labelledby="register-title">
    <h1 id="register-title">Inscription</h1>
    <p class="auth-card__intro">
        Créez votre compte Cône Fraise.
    </p>

    <form action="{{ base }}/register" method="post" class="auth-form">
        {% if errors.message %}
            <p class="auth-error" role="alert">
                {{ errors.message }}
            </p>
        {% endif %}

        <div class="auth-form__field">
            <label for="register-first-name">Prénom</label>
            <input
                id="register-first-name"
                type="text"
                name="first_name"
                value="{{ user.first_name|default('')|e }}"
                autocomplete="given-name"
                maxlength="100"
                required
            >
            {% if errors.first_name %}
                <p class="auth-error">{{ errors.first_name }}</p>
            {% endif %}
        </div>

        <div class="auth-form__field">
            <label for="register-last-name">Nom</label>
            <input
                id="register-last-name"
                type="text"
                name="last_name"
                value="{{ user.last_name|default('')|e }}"
                autocomplete="family-name"
                maxlength="100"
                required
            >
            {% if errors.last_name %}
                <p class="auth-error">{{ errors.last_name }}</p>
            {% endif %}
        </div>

        <div class="auth-form__field">
            <label for="register-email">Courriel</label>
            <input
                id="register-email"
                type="email"
                name="email"
                value="{{ user.email|default('')|e }}"
                autocomplete="email"
                required
                maxlength="255"
                data-check-email-url="{{ base }}/api/check-email"
                aria-describedby="register-email-status"
            >
            <p
                id="register-email-status"
                role="status"
                aria-live="polite"
></p>
            {% if errors.email %}
                <p class="auth-error">{{ errors.email }}</p>
            {% endif %}
        </div>

        <div class="auth-form__field">
            <label for="register-role">Type de compte</label>
            <select id="register-role" name="role" required>
                <option value="client"
                    {% if user.role|default('client') == 'client' %}
                        selected
                    {% endif %}
                >
                    Client
                </option>
                <option value="owner"
                    {% if user.role|default('') == 'owner' %}
                        selected
                    {% endif %}
                >
                    Propriétaire de crèmerie
                </option>
            </select>
            {% if errors.role %}
                <p class="auth-error">{{ errors.role }}</p>
            {% endif %}
        </div>

        <div class="auth-form__field">
            <label for="register-password">Mot de passe</label>
            <input
                id="register-password"
                type="password"
                name="password"
                autocomplete="new-password"
                required
            >
            <button
                type="button"
                class="button"
                data-password-toggle="register-password"
                aria-controls="register-password"
                aria-pressed="false"
                hidden
>
    Afficher le mot de passe
</button>
            {% if errors.password %}
                <p class="auth-error">{{ errors.password }}</p>
            {% endif %}
        </div>

        <div class="auth-form__field">
            <label for="register-password-confirm">
                Confirmation du mot de passe
            </label>
            <input
                id="register-password-confirm"
                type="password"
                name="password_confirm"
                autocomplete="new-password"
                required
            >
            <button
                type="button"
                class="button"
                data-password-toggle="register-password-confirm"
                aria-controls="register-password-confirm"
                aria-pressed="false"
                hidden
>
    Afficher la confirmation
</button>
            {% if errors.password_confirm %}
                <p class="auth-error">{{ errors.password_confirm }}</p>
            {% endif %}
        </div>

        <button type="submit" class="button button--primary">
            S’inscrire
        </button>
    </form>

    <p class="auth-card__switch">
        Déjà un compte ?
        <a href="{{ base }}/login">Se connecter</a>
    </p>

    <a href="{{ base }}/home">Retour à l accueil</a>
</section>

{% include 'layouts/footer.php' %}