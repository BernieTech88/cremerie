{% include 'layouts/header.php'
    with {'title': 'Commandes reçues'} %}

<h1
    id="owner-orders-title"
    data-csrf-token="{{ session.order_status_csrf_token|default('')|e }}"
>
    Commandes reçues
</h1>

{% for order in orders %}

    <article class="shop-review">

        <h2>
            {{ order.order_number }}
        </h2>

        <p>
            Statut : {{ order.status }}
        </p>

        <p>
            Date : {{ order.created_at }}
        </p>

        <form
            method="post"
            action="{{ base }}/owner/orders/status"
            class="order-status-form"
        >
        <input
                type="hidden"
                name="csrf_token"
                value="{{ session.order_status_csrf_token|default('')|e }}"
            >

        <input
                type="hidden"
                name="id"
                value="{{ order.id }}"
            >

            <button
                type="submit"
                name="status"
                value="confirmed"
            >
                Confirmer
            </button>

            <button
                type="submit"
                name="status"
                value="preparing"
            >
                Préparer
            </button>

            <button
                type="submit"
                name="status"
                value="completed"
            >
                Compléter
            </button>

            <button
                type="submit"
                name="status"
                value="cancelled"
            >
                Annuler
            </button>

        </form>

    </article>

{% else %}

    <p>
        Aucune commande reçue.
    </p>

{% endfor %}

{% include 'layouts/footer.php' %}