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

                <li>
                    <a class="site-nav__link" href="{{ base }}/">
                        Accueil
                    </a>
                </li>

                {% if session.user_id %}

                    <li>
                        <a class="site-nav__link" href="{{ base }}/shops">
                            Les crèmeries
                        </a>
                    </li>

                    {% if session.role in ['owner', 'admin'] %}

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
    <a class="site-nav__link"
       href="{{ base }}/owner/orders">
        Commandes reçues
    </a>
</li>
                    {% endif %}

                    <li>
                        <a class="button button--primary" href="{{ base }}/logout">
                            Déconnexion
                        </a>
                    </li>

                {% else %}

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

            </ul>
        </nav>
    </div>
</header>