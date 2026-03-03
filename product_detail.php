<?php
require 'config.php';

if (!isset($_GET['id'])) {
    die("Produit non trouvé");
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Produit inexistant");
}
?>

<?php include 'header.php'; ?>

<div class="container">
    <div class="product-card">
        <h2><?= htmlspecialchars($product['name']) ?></h2>

        <p class="price">
            <?= htmlspecialchars($product['price']) ?> $
        </p>

        <p>
            <?= htmlspecialchars($product['description']) ?>
        </p>

        <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <input type="number" name="quantity" value="1" min="1">
            <button class="btn">Ajouter au panier</button>
        </form>
    </div>
</div>