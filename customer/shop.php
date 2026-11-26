<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/product_handler.php';
require_once __DIR__ . '/../includes/validation.php';

$pageTitle = 'Shop';

$categories = get_categories($pdo);
$categorySlug = sanitize_string($_GET['category'] ?? '', 100);
$search = sanitize_string($_GET['q'] ?? '', 100);

$sql = '
    SELECT p.*, c.name AS category_name, c.slug AS category_slug
    FROM products p
    JOIN categories c ON c.id = p.category_id
    WHERE 1=1
';
$params = [];

if ($categorySlug) {
    $sql .= ' AND c.slug = ?';
    $params[] = $categorySlug;
}

if ($search) {
    $sql .= ' AND (p.name LIKE ? OR p.description LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

$sql .= ' ORDER BY p.name ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1 class="section-title" style="text-align:left;margin-bottom:20px;">Shop</h1>

    <form method="get" class="filters">
        <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search products..." style="padding:8px 12px;border:1px solid var(--border);width:220px;">
        <button type="submit" class="btn btn-outline btn-sm">Search</button>
    </form>

    <div class="filters">
        <a href="<?= url('customer/shop.php') ?>" class="filter-link <?= !$categorySlug ? 'active' : '' ?>">All</a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= url('customer/shop.php?category=' . e($cat['slug'])) ?>"
               class="filter-link <?= $categorySlug === $cat['slug'] ? 'active' : '' ?>">
                <?= e($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <h2>No products found</h2>
            <p>Try a different category or search term.</p>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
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
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
