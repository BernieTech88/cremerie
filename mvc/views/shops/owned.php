{% include 'layouts/header.php' with {'title': session.role == 'admin' ? 'Gérer les crèmeries' : 'Mes crèmeries'} %}

<div class="container" style="padding: 2rem;">

    <h1>
        {% if session.role == 'admin' %}
            Gérer les crèmeries
        {% else %}
            Mes crèmeries
        {% endif %}
    </h1>

    <table style="width: 100%; border-collapse: collapse; margin-top: 2rem; background: white;">
        <thead>
            <tr style="background: #f4f4f4; text-align: left;">
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;">ID</th>
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;">Nom</th>
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;">Adresse</th>
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;">Code postal</th>
                <th style="padding: 1rem; border-bottom: 2px solid #ddd;">Actions</th>
            </tr>
        </thead>
        <tbody>
            {% for shop in shops %}
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 1rem;">{{ shop.id }}</td>
                    <td style="padding: 1rem;">{{ shop.name }}</td>
                    <td style="padding: 1rem;">{{ shop.address }}</td>
                    <td style="padding: 1rem;">{{ shop.postal_code }}</td>
                    <td style="padding: 1rem; display: flex; gap: 0.5rem;">

                        {# Bouton Voir #}
                        <a href="{{ base }}/shop/show?id={{ shop.id }}" class="button" style="background: #5bc0de; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px;">
                            Voir
                        </a>

                        {# Bouton Modifier (avec la classe de ton bouton bleu) #}
                        <a href="{{ base }}/shop/edit?id={{ shop.id }}" class="button button--primary" style="padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px;">
                            Modifier
                        </a>

                        {# Bouton Supprimer (Formulaire POST) #}
                        <form method="post" action="{{ base }}/shop/delete" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette crèmerie ?');" style="margin: 0;">
                            <input type="hidden" name="id" value="{{ shop.id }}">
                            <button type="submit" class="button" style="background: #d9534f; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer;">
                                Supprimer
                            </button>
                        </form>

                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan="5" style="padding: 2rem; text-align: center;">Aucune crèmerie à afficher.</td>
                </tr>
            {% endfor %}
        </tbody>
    </table>

    <div style="margin-top: 2rem;">
        <a href="{{ base }}/shop/create" class="button button--primary" style="text-decoration: none; padding: 1rem 2rem;">
            Ajouter une crèmerie
        </a>
        <a href="{{ base }}/shops" class="button" style="background: #5bc0de; color: white; text-decoration: none; padding: 1rem 2rem; margin-left: 1rem;">
            Retour aux crèmeries
        </a>
    </div>

</div>

{% include 'layouts/footer.php' %}