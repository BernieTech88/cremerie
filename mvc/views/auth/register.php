<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Inscription</title>

    <link
        rel="stylesheet"
        href="{{ asset }}/css/style-global.css"
    >

</head>

<body>

<div class="container">

    <form action="{{ base }}/register" method="post">

        <h2>Inscription</h2>

        {% if errors.message %}
            <span class="error">
                {{ errors.message }}
            </span>
        {% endif %}

        <label>

            Prénom

            <input
                type="text"
                name="first_name"
                value="{{ user.first_name|default('') }}"
                required
            >

            {% if errors.first_name %}
                <span class="error">
                    {{ errors.first_name }}
                </span>
            {% endif %}

        </label>

        <label>

            Nom

            <input
                type="text"
                name="last_name"
                value="{{ user.last_name|default('') }}"
                required
            >

            {% if errors.last_name %}
                <span class="error">
                    {{ errors.last_name }}
                </span>
            {% endif %}

        </label>

        <label>

            Courriel

            <input
                type="email"
                name="email"
                value="{{ user.email|default('') }}"
                required
            >

            {% if errors.email %}
                <span class="error">
                    {{ errors.email }}
                </span>
            {% endif %}

        </label>

        <label>

            Type de compte

            <select name="role" required>

                <option value="client"
                    {% if user.role|default('') == 'client' %}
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

                <option value="admin"
                    {% if user.role|default('') == 'admin' %}
                        selected
                    {% endif %}
                >
                    Administrateur
                </option>

            </select>

            {% if errors.role %}
                <span class="error">
                    {{ errors.role }}
                </span>
            {% endif %}

        </label>

        <label>

            Mot de passe

            <input
                type="password"
                name="password"
                required
            >

            {% if errors.password %}
                <span class="error">
                    {{ errors.password }}
                </span>
            {% endif %}

        </label>

        <label>

            Confirmation du mot de passe

            <input
                type="password"
                name="password_confirm"
                required
            >

            {% if errors.password_confirm %}
                <span class="error">
                    {{ errors.password_confirm }}
                </span>
            {% endif %}

        </label>

        <input
            type="submit"
            class="btn"
            value="S'inscrire"
        >

    </form>

    <a
        href="{{ base }}/home"
        class="btn"
        style="margin-top:15px;"
    >
        Retour
    </a>

</div>

</body>

</html>