{% extends "base.mvc.php" %}

{% block title %}New Product{% endblock %}

{% block body %}

<h1>New Product</h1>

<form method="post" action="<?= $_ENV["APP_URL"] ?>/products/create">
    {% include "Products/form.mvc.php" %}
</form>

{% endblock %}