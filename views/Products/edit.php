<h1>Edit Product</h1>

<form method="post" action="<?= $_ENV["APP_URL"] ?>/products/<?= $product["id"] ?>/update">
    <?php require "form.php" ?>
</form>

<p><a href="/<?= $_ENV["APP_URL"] ?>/products/<?= $product["id"] ?>/show">Cancel</a></p>

</body>

</html>