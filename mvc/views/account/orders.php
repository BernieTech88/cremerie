{% include 'layouts/header.php' with {'title': 'Mes commandes'} %}
<div class="container">
<h1>Mes commandes</h1>

{% for order in orders %}

    <article class="shop-review">

        <h2>
          {{ order.order_number|e }}
        </h2>

        <p>
           Statut : {{ order.status|e }}
        </p>

        <p>
            Date : {{ order.created_at|e }}
        </p>

        <a href="{{ base }}/account/order/show?id={{ order.id }}">
            Voir le détail
        </a>

    </article>

{% else %}

    <p>
        Aucune commande à afficher.
    </p>

{% endfor %}
</div>

{% include 'layouts/footer.php' %}