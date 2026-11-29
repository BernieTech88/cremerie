<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ title|default('Crèmerie') }} — Cône Fraise</title>
    <link rel="stylesheet" href="{{ asset }}/css/style.css">
</head>
<body>
    <a class="skip-link" href="#main-content">Aller au contenu principal</a>

    {% include 'layouts/nav.php' %}

    <main id="main-content" class="site-main">