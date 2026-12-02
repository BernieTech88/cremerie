{% include 'layouts/header.php' with {'title': shop.name} %}

<a href="{{ base }}/shops">← Toutes les crèmeries</a>

<article class="shop-detail">
    <h1>{{ shop.name }}</h1>

    <p class="shop-detail__rating">
        {% if shop.average_rating is not null %}
            Note moyenne :
            {{ shop.average_rating|number_format(1, ',', ' ') }}/5
            — {{ reviews|length }} avis
        {% else %}
            Aucun avis pour le moment.
        {% endif %}
    </p>
        <section class="shop-gallery" aria-label="Photos de la crèmerie">
        {% for image in images %}
            <img
                src="{{ image.image_url }}"
                alt="Photo {{ loop.index }} de {{ shop.name }}"
                loading="lazy"
            >
        {% else %}
            <p>Aucune photo disponible pour cette crèmerie.</p>
        {% endfor %}
    </section>
    <section class="shop-detail__info">
        <h2>À propos</h2>

        {% if shop.description %}
            <p>{{ shop.description }}</p>
        {% else %}
            <p>Aucune description disponible.</p>
        {% endif %}

        <h2>Adresse</h2>
        <p>
            {{ shop.address }}<br>
            {{ shop.city_name }}, {{ shop.province_name }}

            {% if shop.postal_code %}
                <br>{{ shop.postal_code }}
            {% endif %}
        </p>
    </section>
</article>
<section class="shop-reviews">
    <h2>Avis des clients</h2>

    {% for review in reviews %}
        <article class="shop-review">
            <h3>{{ review.first_name }}</h3>
            <p>Note : {{ review.rating }}/5</p>

            {% if review.comment %}
                <p>{{ review.comment }}</p>
            {% endif %}

            <p>
                <time datetime="{{ review.created_at|date('Y-m-d') }}">
                    {{ review.created_at|date('d/m/Y') }}
                </time>
            </p>
        </article>
    {% else %}
        <p>Cette crèmerie n’a pas encore reçu d’avis.</p>
    {% endfor %}
</section>
{% include 'layouts/footer.php' %}