{% include 'layouts/header.php' with {'title': 'Ajouter une crèmerie'} %}

<h1>Ajouter une crèmerie</h1>

<form method="post" action="{{ base }}/shop/create" enctype="multipart/form-data" class="shop-form">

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

       <p id="coordinates-help">
        Coordonnées facultatives pour le tri par proximité.
        Renseignez les deux valeurs avec un point décimal.
    </p>

    <label for="shop-latitude">Latitude</label>
    <input
        id="shop-latitude"
        type="number"
        name="latitude"
        min="-90"
        max="90"
        step="any"
        value="{{ shop.latitude|default('')|e }}"
        aria-describedby="coordinates-help"
    >
    {% if errors.latitude %}
        <p class="error" role="alert">{{ errors.latitude|e }}</p>
    {% endif %}

    <label for="shop-longitude">Longitude</label>
    <input
        id="shop-longitude"
        type="number"
        name="longitude"
        min="-180"
        max="180"
        step="any"
        value="{{ shop.longitude|default('')|e }}"
        aria-describedby="coordinates-help"
    >
    {% if errors.longitude %}
        <p class="error" role="alert">{{ errors.longitude|e }}</p>
    {% endif %}

    {% if errors.coordinates %}
        <p class="error" role="alert">{{ errors.coordinates|e }}</p>
    {% endif %}
    <fieldset id="shop-images">
        <legend>Photos de la crèmerie</legend>

        {# ==========================================
           1. ZONE DES URLS
           ========================================== #}
        <p>
            Ajoutez une photo par URL (facultatif). Vous pourrez en ajouter d'autres avec le bouton ci-dessous.
        </p>

        <div id="image-fields">
            {# ✅ On initialise avec UN SEUL champ vide au lieu de 3 #}
            {% set imageUrls = shop.image_urls|default(['']) %}

            {% for imageUrl in imageUrls %}
                <div class="image-field">
                    <label for="shop-image-url-{{ loop.index }}">
                        URL de la photo {{ loop.index }}
                    </label>

                    <input
                        id="shop-image-url-{{ loop.index }}"
                        type="url"
                        name="image_urls[]"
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
            style="margin-bottom: 2rem;"
        >
            Ajouter une autre photo par URL
        </button>

        {% if errors.images %}
            <p class="error">{{ errors.images }}</p>
        {% endif %}

        <hr style="margin: 2rem 0;">

        {# ==========================================
           2. L'UPLOAD DE FICHIERS
           ========================================== #}
        <label for="images">Ou téléversez des fichiers depuis votre ordinateur</label>
        <input
            type="file"
            id="images"
            name="images[]"
            accept="image/*"
            multiple
        >
        <small>Vous pouvez sélectionner jusqu'à 3 images.</small>

    </fieldset>

    <button type="submit" class="button button--primary" style="margin-top: 2rem;">
        Créer la crèmerie
    </button>

</form>

<script src="{{ asset }}/js/cities.js" defer></script>
<script src="{{ asset }}/js/images.js" defer></script>

{% include 'layouts/footer.php' %}