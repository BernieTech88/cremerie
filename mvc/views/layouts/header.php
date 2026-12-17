<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ title|default('Crèmerie') }} — Cône Fraise</title>
    <link rel="stylesheet" href="{{ asset }}/css/style.css">
    <link rel="stylesheet" href="{{ asset }}/css/theme.css">
    <script src="{{ asset }}/js/theme.js" defer></script>

    {% if extra_css is defined and extra_css %}
        {% for css in extra_css %}
            <link rel="stylesheet" href="{{ asset }}/css/{{ css }}">
        {% endfor %}
    {% endif %}
    <script src="{{ asset }}/js/validation.js" defer></script>
</head>
<body>
    <a class="skip-link" href="#main-content">Aller au contenu principal</a>

    {% include 'layouts/nav.php' %}

    <main id="main-content" class="site-main">
