{% include 'layouts/header.php'
    with {'title': 'Ajouter un produit'} %}

<h1>Ajouter un produit</h1>

<form
    method="post"
    action="{{ base }}/product/create"
    class="shop-form"
>

    <label for="shop_id">
        Crèmerie
    </label>

    <select
        id="shop_id"
        name="shop_id"
        required
    >
        {% for shop in shops %}

            <option value="{{ shop.id }}">
                {{ shop.name }}
            </option>

        {% endfor %}
    </select>

    <label for="name">
        Nom
    </label>

    <input
        type="text"
        id="name"
        name="name"
        required
    >

    <label for="description">
        Description
    </label>

    <textarea
        id="description"
        name="description"
        rows="5"
    ></textarea>

    <label for="price">
        Prix
    </label>

    <input
        type="number"
        id="price"
        name="price"
        step="0.01"
        min="0"
        required
    >

    <button
        type="submit"
        class="button button--primary"
    >
        Ajouter
    </button>

</form>

{% include 'layouts/footer.php' %}