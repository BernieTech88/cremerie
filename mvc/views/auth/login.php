
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <!-- ✅ Changement pour le style principal (cohérent avec l'accueil) -->
    <link rel="stylesheet" href="{{ asset }}/css/style.css">
</head>

<body>

<div class="container" style="max-width: 500px; margin: 4rem auto;">

    <form action="{{ base }}/login" method="post" class="shop-form">

        <h2 style="text-align: center; margin-bottom: 2rem;">Connexion</h2>

        {% if errors.message %}
            <div class="error" style="color: red; margin-bottom: 1rem; text-align: center;">
                {{ errors.message }}
            </div>
        {% endif %}

        <label>
            Courriel
            <!-- ✅ value="" pour forcer le champ à être vide -->
            <input
                type="email"
                name="email"
                value=""
                required
            >
            {% if errors.email %}
                <span class="error" style="color: red;">{{ errors.email }}</span>
            {% endif %}
        </label>

        <label>
            Mot de passe
            <input
                type="password"
                name="password"
                value=""
                required
            >
            {% if errors.password %}
                <span class="error" style="color: red;">{{ errors.password }}</span>
            {% endif %}
        </label>

        <button
            type="submit"
            class="button button--primary"
            style="width: 100%; margin-top: 1rem;"
        >
            Se connecter
        </button>

    </form>

    <div style="text-align: center; margin-top: 2rem;">
        <a href="{{ base }}/home" class="button" style="text-decoration: none;">
            Retour
        </a>
    </div>

</div>

</body>

</html>