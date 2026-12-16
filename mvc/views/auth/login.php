{% include 'layouts/header.php' with {'title': 'Connexion'} %}

<section class="auth-card" aria-labelledby="login-title">
    <h1 id="login-title">Connexion</h1>
    <p class="auth-card__intro">
        Connectez-vous à votre compte Cône Fraise.
    </p>

    <form action="{{ base }}/login" method="post" class="auth-form" autocomplete="off">

        {#  Astuce anti-cache navigateur : champs leurres cachés #}
        <input type="text" name="fake_email" style="display:none;">
        <input type="password" name="fake_password" style="display:none;">

        {% if errors.message %}
            <p class="auth-error" role="alert">
                {{ errors.message }}
            </p>
        {% endif %}

        <div class="auth-form__field">
            <label for="login-email">Courriel</label>
            <input
                id="login-email"
                type="email"
                name="email"
                value=""
                autocomplete="new-password"
                required
                {% if errors.email %}
                    aria-invalid="true"
                    aria-describedby="login-email-error"
                {% endif %}
            >
            {% if errors.email %}
                <p id="login-email-error" class="auth-error">
                    {{ errors.email }}
                </p>
            {% endif %}
        </div>

        <div class="auth-form__field">
            <label for="login-password">Mot de passe</label>
            <input
                id="login-password"
                type="password"
                name="password"
                value=""
                autocomplete="new-password"
                required
                {% if errors.password %}
                    aria-invalid="true"
                    aria-describedby="login-password-error"
                {% endif %}
            >
            <button
                type="button"
                class="button"
                data-password-toggle="login-password"
                aria-controls="login-password"
                aria-pressed="false"
                hidden
>
    Afficher le mot de passe
</button>
            {% if errors.password %}
                <p id="login-password-error" class="auth-error">
                    {{ errors.password }}
                </p>
            {% endif %}
        </div>

        <button type="submit" class="button button--primary">
            Se connecter
        </button>
    </form>

    <p class="auth-card__switch">
        Pas encore de compte ?
        <a href="{{ base }}/register">Créer un compte</a>
    </p>

    <a href="{{ base }}/home">Retour à l accueil</a>
</section>

{% include 'layouts/footer.php' %}