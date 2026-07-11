<h1><?= $product["name"] ?></h1>
<p><?= $product["description"] ?></p>

<p><a href="/<?= $_ENV["APP_URL"] ?>/products/<?= $product["id"] ?>/edit">Edit</a></p>

<p><a href="/<?= $_ENV["APP_URL"] ?>/products/<?= $product["id"] ?>/delete">Delete</a></p>

</body>

</html>