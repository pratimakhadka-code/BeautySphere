<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/product_handler.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('
    SELECT p.*, c.name AS category_name
    FROM products p
    JOIN categories c ON c.id = p.category_id
    WHERE p.id = ?
');
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    set_flash('flash_error', 'Product not found.');
    redirect('customer/shop.php');
}

$pageTitle = $product['name'];

require __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="product-detail">
        <div class="product-detail-image">
            <img src="<?= product_image_url($product['image']) ?>" alt="<?= e($product['name']) ?>">
        </div>
        <div class="product-detail-info">
            <p style="font-size:13px;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);margin-bottom:8px;">
                <?= e($product['category_name']) ?>
            </p>
            <h1><?= e($product['name']) ?></h1>
            <?= render_rating((float) ($product['rating'] ?? 0)) ?>
            <span class="product-price"><?= format_price((float) $product['price']) ?></span>
            <p><?= e($product['description']) ?></p>
            <p class="stock-info">
                <?= $product['stock'] > 0 ? $product['stock'] . ' in stock' : 'Out of stock' ?>
            </p>

            <?php if ($product['stock'] > 0): ?>
                <?php if (is_logged_in() && current_user()['role'] === 'customer'): ?>
                    <form action="<?= url('customer/add_to_cart.php') ?>" method="post" id="add-cart-form" novalidate>
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div class="form-group" style="max-width:120px;">
                            <label for="quantity">Quantity</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                    </form>
                <?php else: ?>
                    <p style="font-size:14px;color:var(--text-muted);margin-bottom:16px;">Sign in to add items to your cart.</p>
                    <a href="<?= url('customer/login.php') ?>" class="btn btn-primary">Sign In</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
