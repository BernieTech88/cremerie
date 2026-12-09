{% include 'layouts/header.php' with {'title': 'Mes favoris'} %}

{#
    Page affichant les crèmeries
    ajoutées aux favoris par le client.
#}

<h1>Mes crèmeries favorites</h1>

{#
    Vérifie si le client possède
    au moins un favori.
#}
{% if shops %}

    <div class="shops-list">

        {#
            Parcourt l'ensemble
            des crèmeries favorites.
        #}
        {% for shop in shops %}

            <article class="shop-review">

                {#
                    Nom de la crèmerie.
                #}
                <h2>
                    {{ shop.name }}
                </h2>

                {#
                    Description de la crèmerie.
                #}
                {% if shop.description %}

                    <p>
                        {{ shop.description }}
                    </p>

                {% endif %}

                {#
                    Adresse de la crèmerie.
                #}
                <p>
                    {{ shop.address }}
                </p>

                {#
                    Lien vers la fiche complète
                    de la crèmerie.
                #}
                <a
                    href="{{ base }}/shops/show?id={{ shop.id }}"
                    class="button button--primary"
                >
                    Voir la crèmerie
                </a>

            </article>

        {% endfor %}

    </div>

{% else %}

    {#
        Message affiché lorsqu'aucune
        crèmerie n'a été ajoutée
        aux favoris.
    #}
    <p>
        Vous n'avez aucune crèmerie dans vos favoris.
    </p>

{% endif %}

{% include 'layouts/footer.php' %}