    <h1>Products</h1>

    <a href="<?= $_ENV["APP_URL"] ?>/products/new">
        New Product
    </a>

    <p>Total: <?= $total ?></p>

    <?php foreach ($products as $product): ?>
        <h2>
            <a href="<?= $_ENV["APP_URL"] ?>/products/<?= $product["id"] ?>/show">
                <?= htmlspecialchars($product["name"]) ?>
            </a>
        </h2>
    <?php endforeach; ?>
    <p>Funciona</p>
    </body>

    </html>