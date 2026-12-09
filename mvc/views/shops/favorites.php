{% include 'layouts/header.php' with {'title': 'Mes favoris'} %}

<h1>Mes favoris</h1>

{% if shops is not empty %}

    <p>{{ shops|length }} crèmerie(s) dans vos favoris.</p>

    <div class="shop-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Nom</th>
                    <th scope="col">Ville</th>
                    <th scope="col">Province</th>
                    <th scope="col">Adresse</th>
                    <th scope="col">Détails</th>
                </tr>
            </thead>

            <tbody>
                {% for shop in shops %}
                    <tr>
                        <td>{{ shop.name }}</td>
                        <td>{{ shop.city_name }}</td>
                        <td>{{ shop.province_name }}</td>
                        <td>{{ shop.address }}</td>
                        <td>
                            <a href="{{ base }}/shop/show?id={{ shop.id }}">
                                Voir
                            </a>
                        </td>
                    </tr>
                {% endfor %}
            </tbody>
        </table>
    </div>

{% else %}

    <p>Vous n’avez pas encore de crèmeries dans vos favoris.</p>

{% endif %}

<p>
    <a href="{{ base }}/shops" class="button button--primary">
        Voir les crèmeries
    </a>
</p>

<p>
    <a href="{{ base }}/home">Retour à l’accueil</a>
</p>

{% include 'layouts/footer.php' %}