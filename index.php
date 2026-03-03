<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'config.php';
$products = get_all_products($pdo);
?>

<?php include 'header.php'; ?>

<div class="container">
    <div class="products">

        <?php foreach($products as $product): ?>
            <div class="product-card">
                <h3><?= htmlspecialchars($product['name']) ?></h3>

                <p class="price">
                    <?= htmlspecialchars($product['price']) ?> $
                </p>

                <p>
                    <?= htmlspecialchars($product['description']) ?>
                </p>

                <a href="product_detail.php?id=<?= $product['id'] ?>" class="btn">
                    Voir détails
                </a>

                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1">
                    <button class="btn">Ajouter au panier</button>
                </form>

            </div>
        <?php endforeach; ?>

    </div>
</div>