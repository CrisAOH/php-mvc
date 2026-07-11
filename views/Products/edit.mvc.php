{% extends "base.mvc.php" %}

{% block title %}Edit Product{% endblock %}

{% block body %}

<h1>Edit Product</h1>

<form method="post" action="<?= $_ENV["APP_URL"] ?>/products/{{ product["id"] }}/update">
    {% include "Products/form.mvc.php" %}
</form>

<p><a href="/<?= $_ENV["APP_URL"] ?>/products/{{ product["id"] }}/show">Cancel</a></p>

{% endblock %}