{% include 'layouts/header.php' with {'title': 'Mon compte'} %}

<h1>Mon compte</h1>

<p>
    Bienvenue dans votre espace client.
</p>

<ul>
    <li>
        <a href="{{ base }}/account/edit">
            Modifier mon profil
        </a>
    </li>

    <li>
        <a href="{{ base }}/account/orders">
            Mes commandes
        </a>
    </li>
</ul>

{% include 'layouts/footer.php' %}