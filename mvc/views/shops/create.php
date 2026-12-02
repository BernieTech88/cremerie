            {% if errors.name %}
                <span class="error">
                    {{ errors.name }}
                </span>
            {% endif %}

        </label>

        {# Description #}
        <label>

            Description

            <textarea
                name="description"
                rows="5"
            >{{ shop.description|default('') }}</textarea>

        </label>

        {# Adresse #}
        <label>

            Adresse

            <input
                type="text"
                name="address"
                value="{{ shop.address|default('') }}"
                required
            >

            {% if errors.address %}
                <span class="error">
                    {{ errors.address }}
                </span>
            {% endif %}

        </label>

        {# Ville #}
        <label>

            Ville

            <select
                name="city_id"
                required
            >

                <option value="">
                    Sélectionnez une ville
                </option>

                {% for city in cities %}

                    <option
                        value="{{ city.id }}"
                    >
                        {{ city.name }}
                    </option>

                {% endfor %}

            </select>

            {% if errors.city_id %}
                <span class="error">
                    {{ errors.city_id }}
                </span>
            {% endif %}

        </label>

        {# Code postal #}
        <label>

            Code postal

            <input
                type="text"
                name="postal_code"
                value="{{ shop.postal_code|default('') }}"
            >

        </label>

        <input
            type="submit"
            class="btn"
            value="Créer la crèmerie"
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
