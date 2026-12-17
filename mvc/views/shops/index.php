{% include 'layouts/header.php' with {'title': 'Annuaire des crèmeries'} %}

<h1>Annuaire des crèmeries</h1>

<form action="{{ base }}/shops" method="get" class="shop-filters" id="shop-filters">
    <div>
        <label for="search">Nom de la crèmerie</label>
        <input
            id="search"
            type="search"
            name="search"
            value="{{ search|e }}"
        >
    </div>

    <div>
        <label for="province">Province</label>
        <select id="province" name="province_id">
            <option value="">Toutes les provinces</option>
            {% for province in provinces %}
                <option
                    value="{{ province.id }}"
                    {% if province_id == province.id %}selected{% endif %}
                >
                    {{ province.name }}
                </option>
            {% endfor %}
        </select>
    </div>

    <div>
        <label for="city">Ville</label>
        <select id="city" name="city_id">
            <option value="">Toutes les villes</option>
            {% for city in cities %}
                <option
                    value="{{ city.id }}"
                    data-province="{{ city.province_id }}"
                    {% if city_id == city.id %}selected{% endif %}
                >
                    {{ city.name }}
                </option>
            {% endfor %}
        </select>
    </div>

    <div>
        <label for="sort">Trier par</label>
        <select id="sort" name="sort">
            <option value="asc" {% if sort == 'asc' %}selected{% endif %}>
                A à Z
            </option>
            <option value="desc" {% if sort == 'desc' %}selected{% endif %}>
                Z à A
            </option>
                        <option value="proximity" id="sort-proximity" {% if sort == 'proximity' %}selected{% endif %}>
                Les plus proches
            </option>
        </select>
    </div>

    <button type="submit" class="button button--primary">
        Rechercher
    </button>

    <a href="{{ base }}/shops">Réinitialiser</a>
</form>

<noscript><p>Le tri par proximité nécessite JavaScript. Les filtres et le tri alphabétique restent disponibles.</p></noscript>

<section id="shop-results" aria-label="Résultats de recherche">
    <p role="status">{{ shops|length }} crèmerie(s) trouvée(s).</p>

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
                {% else %}
                    <tr>
                        <td colspan="5">
                            Aucune crèmerie ne correspond à votre recherche.
                        </td>
                    </tr>
                {% endfor %}
            </tbody>
        </table>
    </div>
</section>

{% if role == 'owner' or role == 'admin' %}
    <p>
        <a href="{{ base }}/shop/create" class="button button--primary">
            Ajouter une crèmerie
        </a>
    </p>
{% endif %}



<script src="{{ asset }}/js/cities.js" defer></script>
<script src="{{ asset }}/js/search.js" defer></script>

{% include 'layouts/footer.php' %}
