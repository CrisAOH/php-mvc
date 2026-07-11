<h1>Delete Product</h1>

<form method="post" action="<?= $_ENV["APP_URL"] ?>/products/<?= $product["id"] ?>/destroy">

    <p>Delete this product?</p>

    <button>Yes</button>
</form>

<p><a href="/<?= $_ENV["APP_URL"] ?>/products/<?= $product["id"] ?>/show">Cancel</a></p>

</body>

</html>