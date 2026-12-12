{% include 'layouts/header.php' with {'title': 'Modifier mon profil'} %}

{% set values = old is defined ? old : user %}
{% set details = old is defined ? old : profile %}

<main class="container">
    <h1>Modifier mon profil</h1>

    {% if errors is defined and errors %}
        <div role="alert">
            <h2>Veuillez corriger les erreurs :</h2>
            <ul>
                {% for error in errors %}
                    <li>{{ error|e }}</li>
                {% endfor %}
            </ul>
        </div>
    {% endif %}

    <form
    method="post"
    action="{{ base }}/account/edit"
    class="shop-form auth-form"
>
        <input
            type="hidden"
            name="csrf_token"
            value="{{ session.profile_csrf_token|default('')|e }}"
>
        <p>
            <label for="first_name">Prénom *</label>
            <input
                type="text"
                id="first_name"
                name="first_name"
                value="{{ values.first_name|default('')|e }}"
                maxlength="100"
                autocomplete="given-name"
                required
            >
        </p>

        <p>
            <label for="last_name">Nom *</label>
            <input
                type="text"
                id="last_name"
                name="last_name"
                value="{{ values.last_name|default('')|e }}"
                maxlength="100"
                autocomplete="family-name"
                required
            >
        </p>

        <p>
            <label for="email">Courriel *</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ values.email|default('')|e }}"
                maxlength="255"
                autocomplete="email"
                required
            >
        </p>

        <p>
            <label for="phone">Téléphone</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ details.phone|default('')|e }}"
                maxlength="20"
                autocomplete="tel"
            >
        </p>

        <p>
            <label for="address">Adresse</label>
            <input
                type="text"
                id="address"
                name="address"
                value="{{ details.address|default('')|e }}"
                maxlength="255"
                autocomplete="street-address"
            >
        </p>

        <p>
            <label for="city_id">Ville</label>
            <select id="city_id" name="city_id">
                <option value="">Aucune ville sélectionnée</option>
                {% for city in cities %}
                    <option
                        value="{{ city.id|e }}"
                        {% if details.city_id|default('') == city.id %}selected{% endif %}
                    >
                        {{ city.name|e }}
                    </option>
                {% endfor %}
            </select>
        </p>

        <p>
            <label for="postal_code">Code postal</label>
            <input
                type="text"
                id="postal_code"
                name="postal_code"
                value="{{ details.postal_code|default('')|e }}"
                maxlength="20"
                autocomplete="postal-code"
            >
        </p>

        <p>
            <label for="birth_date">Date de naissance</label>
            <input
                type="date"
                id="birth_date"
                name="birth_date"
                value="{{ details.birth_date|default('')|e }}"
                autocomplete="bday"
            >
        </p>

        <button type="submit" class="button button--primary">
            Enregistrer
        </button>

        <a href="{{ base }}/account">Annuler</a>
    </form>
</main>

{% include 'layouts/footer.php' %}