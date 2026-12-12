{% include 'layouts/header.php' with {'title': 'Détail de la commande'} %}

<div class="container">
    <h1>Détail de la commande</h1>

    {% if order %}
        <div class="order-summary">
            <p><strong>Numéro :</strong> {{ order.order_number ?? '—' }}</p>
            <p><strong>Statut :</strong> {{ order.status ?? '—' }}</p>
            <p><strong>Date :</strong> {{ order.created_at ?? '—' }}</p>
        </div>

        <h2>Articles</h2>
        {% if items %}
           <div
    class="shop-table"
    role="region"
    aria-label="Articles de la commande"
    tabindex="0"
>
    <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Prix unitaire</th>
                        <th>Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    {% set total = 0 %}
                    {% for item in items %}
                        {% set total = total + item.subtotal %}
                        <tr>
                            <td>{{ item.product_name ?? 'Produit inconnu' }}</td>
                            <td>{{ item.quantity }}</td>
                            <td>{{ item.unit_price|number_format(2) }} $</td>
                            <td>{{ item.subtotal|number_format(2) }} $</td>
                        </tr>
                    {% endfor %}
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Total</th>
                        <th>{{ total|number_format(2) }} $</th>
                    </tr>
                </tfoot>
            </table>
            </div>
        {% else %}
            <p>Aucun article dans cette commande.</p>
        {% endif %}
    {% else %}
        <p>Commande introuvable.</p>
    {% endif %}

    <a href="{{ base }}/account/orders" class="button button--primary order-back">
        Retour aux commandes
    </a>
</div>

{% include 'layouts/footer.php' %}