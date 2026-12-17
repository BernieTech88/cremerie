<header class="site-header">
    <div class="site-header__inner">
        <div class="site-brand">
            <a class="site-logo" href="{{ base }}/">
                Cône Fraise
            </a>
            <p class="site-brand__tagline">
                Une adresse, une pause glacée
            </p>
        </div>

        <nav class="site-nav" aria-label="Navigation principale">
            <ul class="site-nav__list">

                {% if session.user_id %}

                    {# ==========================================
                       MENU SPÉCIFIQUE ADMINISTRATEUR
                       ========================================== #}
                    {% if session.role == 'admin' %}
                        <li><a class="site-nav__link" href="{{ base }}/owner/orders">Commandes reçues</a></li>

                        <li>
                            <a class="site-nav__link" href="{{ base }}/shops/owned">
                                Gérer les crèmeries
                            </a>
                        </li>

                        <li>
                            <a class="site-nav__link" href="{{ base }}/account">
                                Mon compte
                            </a>
                        </li>

                    {# ==========================================
                       MENU SPÉCIFIQUE PROPRIÉTAIRE (OWNER)
                       ========================================== #}
                    {% elseif session.role == 'owner' %}

                        <li>
                            <a class="site-nav__link" href="{{ base }}/shops">
                                Les crèmeries
                            </a>
                        </li>

                        <li>
                            <a class="site-nav__link" href="{{ base }}/shops/owned">
                                Mes crèmeries
                            </a>
                        </li>

                        <li>
                            <a class="site-nav__link" href="{{ base }}/shop/create">
                                Ajouter une crèmerie
                            </a>
                        </li>

                        <li>
                            <a class="site-nav__link" href="{{ base }}/product/create">
                                Ajouter un produit
                            </a>
                        </li>

                        <li>
                            <a class="site-nav__link" href="{{ base }}/owner/orders">
                                Commandes reçues
                            </a>
                        </li>

                        <li>
                            <a class="site-nav__link" href="{{ base }}/account">
                                Mon compte
                            </a>
                        </li>

                    {# ==========================================
                       MENU SPÉCIFIQUE CLIENT
                       ========================================== #}
                    {% elseif session.role == 'client' %}

                        <li>
                            <a class="site-nav__link" href="{{ base }}/shops">
                                Les crèmeries
                            </a>
                        </li>

                        <li>
                            <a class="site-nav__link" href="{{ base }}/account">
                                Mon compte
                            </a>
                        </li>

                        <li>
                            <a class="site-nav__link" href="{{ base }}/account/orders">
                                Mes commandes
                            </a>
                        </li>

                        <li>
                            <a class="site-nav__link" href="{{ base }}/shops/favorites">
                                Mes favoris
                            </a>
                        </li>

                    {% endif %}

                    {# Déconnexion (pour tout le monde) #}
                    <li>
                        <a class="button button--primary" href="{{ base }}/logout">
                            Déconnexion
                        </a>
                    </li>

                {% else %}

                    {# Visiteur non connecté #}
                    <li>
                        <a class="site-nav__link" href="{{ base }}/shops">
                            Les crèmeries
                        </a>
                    </li>

                    <li>
                        <a class="site-nav__link" href="{{ base }}/login">
                            Se connecter
                        </a>
                    </li>

                    <li>
                        <a class="button button--primary" href="{{ base }}/register">
                            Créer un compte
                        </a>
                    </li>

                {% endif %}

                <li>
                    <button type="button" id="theme-toggle" class="site-nav__link"
                        aria-label="Basculer le thème clair / sombre"
                        aria-pressed="false" title="Thème clair / sombre" hidden>🌙</button>
                </li>
            </ul>
        </nav>
    </div>
</header>
