<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Annuaire des crèmeries</title>

    <link
        rel="stylesheet"
        href="{{ asset }}/css/style-global.css"
    >

</head>

<body>

    <h1>Annuaire des crèmeries</h1>

    <div class="container">

        {# Tableau des crèmeries #}
        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Adresse</th>
                    <th>Code postal</th>
                    <th>Détails</th>
                </tr>

            </thead>

            <tbody>

                {# Liste des crèmeries #}
                {% for shop in shops %}

                <tr>

                    <td>{{ shop.id }}</td>

                    <td>{{ shop.name }}</td>

                    <td>{{ shop.address }}</td>

                    <td>{{ shop.postal_code }}</td>

                    <td>

                        <a
                            href="{{ base }}/shop/show?id={{ shop.id }}"
                            class="btn-blue"
                        >
                            Voir
                        </a>

                    </td>

                </tr>

                {% endfor %}

            </tbody>

        </table>

        {# Réservé aux propriétaires et administrateurs #}
        {% if role == 'owner' or role == 'admin' %}

            <a
                href="{{ base }}/shop/create"
                class="btn btn-green"
            >
                Ajouter une crèmerie
            </a>

        {% endif %}

        <a
            href="{{ base }}/home"
            class="btn btn-back"
            style="margin-left:10px;"
        >
            Retour à l'accueil
        </a>

    </div>

</body>

</html>