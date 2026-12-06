{% include 'layouts/header.php' with {'title': 'Ajouter une crèmerie'} %}

<h1>Ajouter une crèmerie</h1>

<form method="post" action="{{ base }}/shop/create" class="shop-form">
    <label for="shop-name">Nom de la crèmerie</label>
    <input
        id="shop-name"
        type="text"
        name="name"
        value="{{ shop.name|default('') }}"
        maxlength="150"
        required
    >
    {% if errors.name %}
        <p class="error">{{ errors.name }}</p>
    {% endif %}

    <label for="shop-description">Description</label>
    <textarea
        id="shop-description"
        name="description"
        rows="5"
    >{{ shop.description|default('') }}</textarea>

    <label for="shop-address">Adresse</label>
    <input
        id="shop-address"
        type="text"
        name="address"
        value="{{ shop.address|default('') }}"
        maxlength="255"
        required
    >
    {% if errors.address %}
        <p class="error">{{ errors.address }}</p>
    {% endif %}
        <label for="shop-province">Province</label>
    <select id="shop-province" name="province_id" required>
        <option value="">Sélectionnez une province</option>

        {% for province in provinces %}
            <option
                value="{{ province.id }}"
                {% if shop.province_id|default('') == province.id %}selected{% endif %}
            >
                {{ province.name }}
            </option>
        {% endfor %}
    </select>
        {% if errors.province_id %}
        <p class="error">{{ errors.province_id }}</p>
    {% endif %}

    <label for="shop-city">Ville</label>
    <select id="shop-city" name="city_id" required>
        <option value="">Sélectionnez une ville</option>

        {% for city in cities %}
            <option
                value="{{ city.id }}"
                {% if shop.city_id|default('') == city.id %}selected{% endif %}
            >
                {{ city.name }}
            </option>
        {% endfor %}
    </select>
    {% if errors.city_id %}
        <p class="error">{{ errors.city_id }}</p>
    {% endif %}
    <p id="cities-status" role="status"></p>

    <label for="shop-postal-code">Code postal</label>
    <input
        id="shop-postal-code"
        type="text"
        name="postal_code"
        value="{{ shop.postal_code|default('') }}"
        maxlength="20"
    >
        <fieldset id="shop-images">
        <legend>Photos de la crèmerie</legend>

        <p>
            Ajoutez jusqu’à trois photos par leur URL.
            Les photos sont facultatives.
        </p>

        <div id="image-fields">
            {% set imageUrls = shop.images|default(['']) %}

            {% for imageUrl in imageUrls %}
                <div class="image-field">
                    <label for="shop-image-{{ loop.index }}">
                        URL de la photo {{ loop.index }}
                    </label>

                    <input
                        id="shop-image-{{ loop.index }}"
                        type="url"
                        name="images[]"
                        value="{{ imageUrl }}"
                        maxlength="255"
                        placeholder="https://exemple.com/photo.jpg"
                    >

                    <p class="image-message" role="status"></p>

                    <img
                        class="image-preview"
                        alt="Aperçu de la photo {{ loop.index }}"
                        hidden
                    >

                    <button type="button" class="image-remove">
                        Retirer cette photo
                    </button>
                </div>
            {% endfor %}
        </div>

        <button
            type="button"
            id="add-image"
            class="button button--primary"
        >
            Ajouter une photo
        </button>

        {% if errors.images %}
            <p class="error">{{ errors.images }}</p>
        {% endif %}
    </fieldset>
    <button type="submit" class="button button--primary">
        Créer la crèmerie
    </button>

    <a href="{{ base }}/home">Retour à l’accueil</a>
</form>
<script src="{{ asset }}/js/cities.js" defer></script>
<script src="{{ asset }}/js/images.js" defer></script>
{% include 'layouts/footer.php' %}
