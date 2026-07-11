{% extends "base.mvc.php" %}

{% block title %} Products {% endblock %}

{% block body %}
<h1>Products</h1>

<a href="/phpmvc/products/new">
    New Product
</a>

<p>Total: {{ total }}</p>

{% foreach ($products as $product): %}
<h2>
    <a href="/phpmvc/products/{{ product["id"] }}/show">
        {{ product["name"] }}
    </a>
</h2>
{% endforeach; %}

{% endblock %}