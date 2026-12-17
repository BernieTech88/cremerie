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

    <section
        class="shop-gallery"
        aria-label="Photos de la crèmerie"
    >

        {% for image in images %}

            <img
                src="{{ image.image_url }}"
                alt="Photo {{ loop.index }} de {{ shop.name }}"
                loading="lazy"
            >

        {% else %}

            <p>
                Aucune photo disponible pour cette crèmerie.
            </p>

        {% endfor %}

    </section>

    <section class="shop-products">

        <h2>Produits</h2>

        {% if session.role == 'owner'
            or session.role == 'admin' %}

            <p>

                <a
                    href="{{ base }}/product/create"
                    class="button button--primary"
                >
                    ➕ Ajouter un produit
                </a>

            </p>

        {% endif %}

        {% for product in products %}

            <article class="shop-review">

                <h3>{{ product.name }}</h3>

                {% if product.description %}

                    <p>{{ product.description }}</p>

                {% endif %}

                <p>
                    Prix : {{ product.price }} $
                </p>

                {% if session.user_id
                    and session.role == 'client' %}

                    <form
                        method="get"
                        action="{{ base }}/order/checkout"
                    >

                        <input
                            type="hidden"
                            name="product_id"
                            value="{{ product.id }}"
                        >

                        <button
                            type="submit"
                            class="button button--primary"
                        >
                            Commander
                        </button>

                    </form>

                {% endif %}

            </article>

        {% else %}

            <p>
                Aucun produit disponible.
            </p>

        {% endfor %}

    </section>

    <section class="shop-detail__info">

        <h2>À propos</h2>

        {% if shop.description %}

            <p>{{ shop.description }}</p>

        {% else %}

            <p>
                Aucune description disponible.
            </p>

        {% endif %}

        <h2>Adresse</h2>

        <p>

            {{ shop.address }}<br>

            {{ shop.city_name }},
            {{ shop.province_name }}

            {% if shop.postal_code %}

                <br>{{ shop.postal_code }}

            {% endif %}

        </p>

    </section>

</article>

{% if session.user_id %}

        <form
        id="favorite-form"
        method="post"
        action="{{ base }}/api/favorite"
    >
        <input
            type="hidden"
            name="shop_id"
            value="{{ shop.id }}"
        >

        <button
            type="submit"
            class="button button--primary"
            aria-pressed="{{ isFavorite ? 'true' : 'false' }}"
        >
            {{ isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris' }}
        </button>

        <p id="favorite-status" role="status"></p>
    </form>

    <script src="{{ asset }}/js/favorites.js" defer></script>

{% endif %}

<section class="shop-reviews">

    <h2>Avis des clients</h2>

    {% if session.user_id %}

        <form
            method="post"
            action="{{ base }}/api/review"
            class="review-form"
            id="review-form"
        >

            <input
                type="hidden"
                name="shop_id"
                value="{{ shop.id }}"
            >

            <div>

                <label for="rating">
                    Note
                </label>

                <select
                    id="rating"
                    name="rating"
                    required
                >

                    <option value="">
                        Choisir une note
                    </option>

                    <option value="1">1 / 5</option>
                    <option value="2">2 / 5</option>
                    <option value="3">3 / 5</option>
                    <option value="4">4 / 5</option>
                    <option value="5">5 / 5</option>

                </select>

            </div>

            <div>

                <label for="comment">
                    Commentaire
                </label>

                <textarea
                    id="comment"
                    name="comment"
                    rows="4"
                ></textarea>

            </div>

            <button type="submit">
                Envoyer mon avis
            </button>

        </form>
        <p id="review-status" role="status"></p>
        <script src="{{ asset }}/js/reviews.js" defer></script>

    {% endif %}
        <div id="review-list">

    {% for review in reviews %}

        <article class="shop-review">

            <h3>
                {{ review.first_name }}
            </h3>

            <p>
                Note : {{ review.rating }}/5
            </p>

            {% if review.comment %}

                <p>
                    {{ review.comment }}
                </p>

            {% endif %}

            <p>

                <time
                    datetime="{{ review.created_at|date('Y-m-d') }}"
                >
                    {{ review.created_at|date('d/m/Y') }}
                </time>

            </p>

        </article>

    {% else %}

        <p>
            Cette crèmerie n a pas encore reçu d avis.
        </p>

    {% endfor %}
</div>
</section>

{% include 'layouts/footer.php' %}