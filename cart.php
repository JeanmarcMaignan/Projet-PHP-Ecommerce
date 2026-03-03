<?php
session_start();
require 'config.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<?php include 'header.php'; ?>

<div class="container">
    <h2>Votre Panier</h2>

    <?php if (empty($cart)): ?>
        <p>Panier vide.</p>
    <?php else: ?>
        <?php foreach ($cart as $id => $quantity): 
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();

            if (!$product) continue;

            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;
        ?>
            <div class="product-card">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p>Quantité: <?= $quantity ?></p>
                <p>Sous-total: <?= $subtotal ?> $</p>
            </div>
        <?php endforeach; ?>

        <h3>Total: <?= $total ?> $</h3>
    <?php endif; ?>
</div>