{% include 'layouts/header.php' with {'title': 'Confirmation de commande'} %}

<h1>Confirmation de commande</h1>

{% if product %}

    <article class="shop-review">

        <h2>{{ product.name }}</h2>

        {% if product.description %}

            <p>
                {{ product.description }}
            </p>

        {% endif %}

        <p>
            Prix unitaire : {{ product.price }} $
        </p>

    </article>

    <form
        method="post"
        action="{{ base }}/order/checkout"
    >
        <input
            type="hidden"
            name="csrf_token"
            value="{{ session.checkout_csrf_token|default('')|e }}"
        >
        <input
            type="hidden"
            name="product_id"
            value="{{ product.id }}"
        >

        <div>

            <label for="quantity">
                Quantité
            </label>

            <input
                type="number"
                id="quantity"
                name="quantity"
                value="1"
                min="1"
                required
            >

        </div>

        <button
            type="submit"
            class="button button--primary"
        >
            Confirmer la commande
        </button>

    </form>

{% else %}

    <p>
        Produit introuvable.
    </p>

{% endif %}

<p>
    <a href="{{ base }}/shops">
        Retour aux crèmeries
    </a>
</p>

{% include 'layouts/footer.php' %}