<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Home';

$categories = $pdo->query('SELECT * FROM categories ORDER BY name LIMIT 6')->fetchAll();

$bestSellers = $pdo->query('
    SELECT p.*, c.name AS category_name
    FROM products p
    JOIN categories c ON c.id = p.category_id
    WHERE p.stock > 0
    ORDER BY p.sales_count DESC, p.rating DESC
    LIMIT 12
')->fetchAll();

$featured = $pdo->query('
    SELECT p.*, c.name AS category_name
    FROM products p
    JOIN categories c ON c.id = p.category_id
    ORDER BY p.created_at DESC
    LIMIT 8
')->fetchAll();

require_once __DIR__ . '/includes/product_handler.php';
$pageScripts = ['assets/js/carousel.js'];
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container">
        <h1>Beauty, thoughtfully curated</h1>
        <p>Discover skincare, makeup, and personal care essentials chosen for quality and simplicity.</p>
        <a href="<?= url('customer/shop.php') ?>" class="btn btn-primary">Browse Collection</a>
    </div>
</section>

<section class="bestsellers-section">
    <div class="container">
        <div class="section-header-row">
            <h2 class="section-title" style="text-align:left;margin:0;">Best Sellers</h2>
            <span class="section-tag">Most bought</span>
        </div>
        <div class="carousel-wrap">
            <div class="carousel-track" id="bestseller-carousel">
                <?php foreach ($bestSellers as $product): ?>
                    <article class="carousel-card">
                        <a href="<?= url('customer/product.php?id=' . $product['id']) ?>">
                            <div class="product-card-image">
                                <img src="<?= product_image_url($product['image']) ?>" alt="<?= e($product['name']) ?>">
                            </div>
                            <div class="product-card-body">
                                <h3><?= e($product['name']) ?></h3>
                                <?= render_rating((float) ($product['rating'] ?? 0)) ?>
                                <span class="product-price"><?= format_price((float) $product['price']) ?></span>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
                <?php foreach ($bestSellers as $product): ?>
                    <article class="carousel-card" aria-hidden="true">
                        <a href="<?= url('customer/product.php?id=' . $product['id']) ?>" tabindex="-1">
                            <div class="product-card-image">
                                <img src="<?= product_image_url($product['image']) ?>" alt="">
                            </div>
                            <div class="product-card-body">
                                <h3><?= e($product['name']) ?></h3>
                                <?= render_rating((float) ($product['rating'] ?? 0)) ?>
                                <span class="product-price"><?= format_price((float) $product['price']) ?></span>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="container">
    <h2 class="section-title">Shop by Category</h2>
    <div class="category-grid">
        <?php foreach ($categories as $cat): ?>
            <a href="<?= url('customer/shop.php?category=' . e($cat['slug'])) ?>" class="category-card">
                <h3><?= e($cat['name']) ?></h3>
            </a>
        <?php endforeach; ?>
    </div>

    <h2 class="section-title">New Arrivals</h2>
    <div class="product-grid">
        <?php foreach ($featured as $product): ?>
            <article class="product-card">
                <a href="<?= url('customer/product.php?id=' . $product['id']) ?>">
                    <div class="product-card-image">
                        <img src="<?= product_image_url($product['image']) ?>" alt="<?= e($product['name']) ?>">
                    </div>
                    <div class="product-card-body">
                        <h3><?= e($product['name']) ?></h3>
                        <?= render_rating((float) ($product['rating'] ?? 0)) ?>
                        <span class="product-price"><?= format_price((float) $product['price']) ?></span>
                    </div>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
