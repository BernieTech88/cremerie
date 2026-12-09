{% include 'layouts/header.php' with {'title': 'Détail de la commande'} %}

<h1>Détail de la commande</h1>

<p>
    Les informations de la commande apparaîtront ici.
</p>

<a href="{{ base }}/account/orders">
    Retour aux commandes
</a>

{% include 'layouts/footer.php' %}