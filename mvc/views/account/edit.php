{% include 'layouts/header.php' with {'title': 'Modifier mon profil'} %}

<h1>Modifier mon profil</h1>

<form method="post" action="{{ base }}/account/edit">

    <label for="first_name">
        Prénom
    </label>

    <input
        type="text"
        id="first_name"
        name="first_name"
    >

    <label for="last_name">
        Nom
    </label>

    <input
        type="text"
        id="last_name"
        name="last_name"
    >

    <button
        type="submit"
        class="button button--primary"
    >
        Enregistrer
    </button>

</form>

{% include 'layouts/footer.php' %}