<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Crèmerie</title>

    <link
        rel="stylesheet"
        href="{{ asset }}/css/style.css"
    >

</head>

<body class="home">

    <div class="overlay"></div>

    <div class="home-top">

        <h1 class="home-title">
            Répertoire des crèmeries
        </h1>

        {% if not isConnected %}

            <p class="home-subtitle">
                Annuaire de cremerie </p>

        {% else %}

            <p class="home-subtitle">
                Bienvenue {{ first_name }}
            </p>

        {% endif %}

    </div>

    <div class="home-bottom">

        {# Visiteur #}
        {% if not isConnected %}

            <nav class="home-menu">

                <a
                    href="{{ base }}/shops"
                    class="btn"
                >
                    Voir les crèmeries
                </a>

                <a
                    href="{{ base }}/login"
                    class="btn"
                >
                    Connexion
                </a>

                <a
                    href="{{ base }}/register"
                    class="btn"
                >
                    Inscription
                </a>

            </nav>

        {# Administrateur #}
        {% elseif role == 'admin' %}

            <nav class="home-menu">

                <a
                    href="{{ base }}/shops"
                    class="btn"
                >
                    Crèmeries
                </a>

                <a
                    href="{{ base }}/account"
                    class="btn"
                >
                    Comptes
                </a>

                <a
                    href="{{ base }}/logout"
                    class="btn"
                >
                    Déconnexion
                </a>

            </nav>

        {# Propriétaire #}
        {% elseif role == 'owner' %}

            <nav class="home-menu">

                <a
                    href="{{ base }}/shops/owned"
                    class="btn"
                >
                    Mes crèmeries
                </a>

                <a
                    href="{{ base }}/shop/create"
                    class="btn"
                >
                    Ajouter une crèmerie
                </a>

                <a
                    href="{{ base }}/logout"
                    class="btn"
                >
                    Déconnexion
                </a>

            </nav>

        {# Client #}
        {% elseif role == 'client' %}

            <nav class="home-menu">

                <a
                    href="{{ base }}/shops"
                    class="btn"
                >
                    Voir les crèmeries
                </a>

                <a
                    href="{{ base }}/account/orders"
                    class="btn"
                >
                    Mes commandes
                </a>

                <a
                    href="{{ base }}/shops/favorites"
                    class="btn"
                >
                    Mes favoris
                </a>

                <a
                    href="{{ base }}/logout"
                    class="btn"
                >
                    Déconnexion
                </a>

            </nav>

        {% endif %}

    </div>

</body>

</html>