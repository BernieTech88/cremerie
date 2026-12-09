{% include 'layouts/header.php' with {'title': 'Commande réussie'} %}

<h1>Commande enregistrée</h1>

<p>
    Votre commande a été enregistrée avec succès.
</p>

<p>
    Merci pour votre achat !
</p>

<a href="{{ base }}/shops">
    Retour aux crèmeries
</a>

{% include 'layouts/footer.php' %}