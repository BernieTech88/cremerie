{% include 'layouts/header.php'
    with {'title': 'Modifier une crèmerie'} %}

{#
    Formulaire de modification
    d'une crèmerie.
#}

<h1>Modifier une crèmerie</h1>

<form
    method="post"
    action="{{ base }}/shop/edit"
    enctype="multipart/form-data"
    class="shop-form"
>

    {#
        Identifiant de la crèmerie.
    #}
    <input
        type="hidden"
        name="id"
        value="{{ shop.id }}"
    >

    {#
        Nom de la crèmerie.
    #}
    <label for="name">
        Nom
    </label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ shop.name }}"
        required
    >

    {#
        Description de la crèmerie.
    #}
    <label for="description">
        Description
    </label>

    <textarea
        id="description"
        name="description"
        rows="6"
    >{{ shop.description }}</textarea>

    {#
        Adresse.
    #}
    <label for="address">
        Adresse
    </label>

    <input
        type="text"
        id="address"
        name="address"
        value="{{ shop.address }}"
        required
    >

    {#
        Code postal.
    #}
    <label for="postal_code">
        Code postal
    </label>

    <input
        type="text"
        id="postal_code"
        name="postal_code"
        value="{{ shop.postal_code }}"
    >

    {#
        Ville associée à la crèmerie.
    #}
    <label for="city_id">
        Ville
    </label>

    <select
        id="city_id"
        name="city_id"
        required
    >

        {% for city in cities %}

            <option
                value="{{ city.id }}"
                {% if city.id == shop.city_id %}
                    selected
                {% endif %}
            >
                {{ city.name }}
            </option>

        {% endfor %}

    </select>

    {#
        Images déjà enregistrées.
    #}
    {% if images %}

        <h2>
            Images actuelles
        </h2>

        <div class="shop-gallery">

            {% for image in images %}

                <img
                    src="{{ image.image_url }}"
                    alt="Image de la crèmerie"
                    loading="lazy"
                >

            {% endfor %}

        </div>

    {% endif %}

    {#
        Ajout ou remplacement d'images.
        Maximum : 3 images.
    #}
    <label for="images">
        Ajouter des images
    </label>

    <input
        type="file"
        id="images"
        name="images[]"
        accept="image/*"
        multiple
    >

    <small>
        Vous pouvez téléverser jusqu'à 3 images.
    </small>

    {#
        Enregistrement.
    #}
    <button
        type="submit"
        class="button button--primary"
    >
        Enregistrer les modifications
    </button>

</form>

{#
    Suppression de la crèmerie.
#}
<form
    method="post"
    action="{{ base }}/shop/delete"
    style="margin-top: 1rem;"
>

    <input
        type="hidden"
        name="id"
        value="{{ shop.id }}"
    >

    <button
        type="submit"
        class="button"
    >
        Supprimer la crèmerie
    </button>

</form>

{% include 'layouts/footer.php' %}