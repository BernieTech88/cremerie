{% include 'layouts/header.php' with {'title': 'Mon compte'} %}

<div class="container" style="padding: 2rem 1rem; display: flex; flex-direction: column; align-items: center;">

    {# ✅ Titre centré #}
    <h1 style="font-size: 2.5rem; margin-bottom: 2rem; color: #8c3b32;">
        Bienvenue {{ user.first_name }}
    </h1>

    {% if user %}

        {# ✅ Le cadre avec une largeur fixe (max 600px) #}
        <article class="shop-review" style="width: 100%; max-width: 600px; text-align: left; margin-bottom: 2rem;">
            <h2>Mon Profil</h2>
            <p><strong>Nom complet :</strong> {{ user.first_name }} {{ user.last_name }}</p>
            <p><strong>Courriel :</strong> {{ user.email }}</p>

            {% if profile and (profile.phone or profile.address or profile.city_name) %}
                <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #eee;">
                {% if profile.phone %}<p><strong>Téléphone :</strong> {{ profile.phone }}</p>{% endif %}
                {% if profile.address %}<p><strong>Adresse :</strong> {{ profile.address }}</p>{% endif %}
                {% if profile.city_name %}
                    <p><strong>Ville :</strong>
                        {{ profile.city_name }}
                        {% if profile.province_name %} ({{ profile.province_name }}){% endif %}
                    </p>
                {% endif %}
                {% if profile.postal_code %}<p><strong>Code postal :</strong> {{ profile.postal_code }}</p>{% endif %}
                {% if profile.birth_date %}<p><strong>Date de naissance :</strong> {{ profile.birth_date }}</p>{% endif %}
            {% endif %}
        </article>

        {# ✅ Bouton centré, mais qui garde sa taille naturelle #}
        <div>
            <a href="{{ base }}/account/edit" class="button button--primary" style="display: inline-block; padding: 1rem 2rem;">
                Modifier mon profil
            </a>
        </div>

    {% else %}
        <p>Utilisateur introuvable.</p>
    {% endif %}
</div>

{% include 'layouts/footer.php' %}