<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Mes crèmeries</title>

    <link
        rel="stylesheet"
        href="{{ asset }}/css/style-global.css"
    >

</head>

<body>

<h1>Mes crèmeries</h1>

<div class="container">

    {% if shops %}

        {# Tableau des crèmeries du propriétaire #}
        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Adresse</th>
                    <th>Code postal</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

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

                        <a
                            href="{{ base }}/shop/edit?id={{ shop.id }}"
                            class="btn-green"
                        >
                            Modifier
                        </a>

                    </td>

                </tr>

                {% endfor %}

            </tbody>

        </table>

    {% else %}

        <p>
            Vous ne possédez actuellement aucune crèmerie.
        </p>

    {% endif %}

    {# Boutons d'action #}
    <a
        href="{{ base }}/shop/create"
        class="btn btn-green"
    >
        Ajouter une crèmerie
    </a>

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