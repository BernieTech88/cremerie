{% include 'layouts/header.php' with {'title': 'Modifier mon profil'} %}

<h1>Modifier mon profil</h1>

<form method="post" action="{{ base }}/account/edit" class="shop-form" novalidate>

    <h2>Informations du compte</h2>

    <label for="first_name">Prénom</label>
    <input
        type="text"
        id="first_name"
        name="first_name"
        value="{{ user.first_name|default('') }}"
        required
    >
    {% if errors.first_name %}<p class="error">{{ errors.first_name }}</p>{% endif %}

    <label for="last_name">Nom</label>
    <input
        type="text"
        id="last_name"
        name="last_name"
        value="{{ user.last_name|default('') }}"
        required
    >
    {% if errors.last_name %}<p class="error">{{ errors.last_name }}</p>{% endif %}

    <label for="email">Adresse courriel</label>
    <input
        type="email"
        id="email"
        name="email"
        value="{{ user.email|default('') }}"
        required
    >
    {% if errors.email %}<p class="error">{{ errors.email }}</p>{% endif %}

    <label for="password">Nouveau mot de passe (facultatif)</label>
    <input
        type="password"
        id="password"
        name="password"
        placeholder="Laisser vide pour conserver le mot de passe actuel"
    >
    {% if errors.password %}<p class="error">{{ errors.password }}</p>{% endif %}

    <label for="password_confirm">Confirmer le mot de passe</label>
    <input
        type="password"
        id="password_confirm"
        name="password_confirm"
    >
    {% if errors.password_confirm %}<p class="error">{{ errors.password_confirm }}</p>{% endif %}

    <h2>Informations personnelles</h2>

    <label for="phone">Téléphone</label>
    <input
        type="text"
        id="phone"
        name="phone"
        value="{{ profile.phone|default('') }}"
    >

    <label for="address">Adresse</label>
    <input
        type="text"
        id="address"
        name="address"
        value="{{ profile.address|default('') }}"
    >

    <label for="province_id">Province</label>
    <select id="province_id" name="province_id">
        <option value="">Sélectionnez une province</option>
        {% for province in provinces %}
            <option
                value="{{ province.id }}"
                {% if profile.province_id|default('') == province.id %}selected{% endif %}
            >
                {{ province.name }}
            </option>
        {% endfor %}
    </select>

    <label for="city_id">Ville</label>
    <select id="city_id" name="city_id">
        <option value="">Sélectionnez une ville</option>
        {% for city in cities %}
            <option
                value="{{ city.id }}"
                {% if profile.city_id|default('') == city.id %}selected{% endif %}
            >
                {{ city.name }}
            </option>
        {% endfor %}
    </select>

    <label for="postal_code">Code postal</label>
    <input
        type="text"
        id="postal_code"
        name="postal_code"
        value="{{ profile.postal_code|default('') }}"
    >

    <button type="submit" class="button button--primary" style="margin-top: 1.5rem;">
        Enregistrer
    </button>

</form>

<script src="{{ asset }}/js/cities.js" defer></script>
<script src="{{ asset }}/js/validation.js" defer></script>

{% include 'layouts/footer.php' %}