<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/product_handler.php';
require_once __DIR__ . '/../includes/validation.php';

require_staff();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    set_flash('flash_error', 'Product not found.');
    redirect('employee/dashboard.php');
}

$pageTitle = 'Edit Product';
$categories = get_categories($pdo);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nameCheck = validate_product_name($_POST['name'] ?? '');
    $priceCheck = validate_price($_POST['price'] ?? '');
    $stockCheck = validate_quantity($_POST['stock'] ?? 0, 9999);
    $categoryId = (int) ($_POST['category_id'] ?? 0);

    if (!$nameCheck['valid']) {
        $errors[] = $nameCheck['error'];
    }
    if (!$priceCheck['valid']) {
        $errors[] = $priceCheck['error'];
    }
    if (!$stockCheck['valid']) {
        $errors[] = $stockCheck['error'];
    }
    if ($categoryId < 1) {
        $errors[] = 'Please select a category.';
    }

    $image = handle_product_upload($_FILES['image'] ?? null, $product['image']) ?? $product['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE && $image === null) {
        $errors[] = 'Invalid image file.';
    }

    if (empty($errors)) {
        $data = [
            'category_id' => $categoryId,
            'name' => $nameCheck['value'],
            'description' => sanitize_string($_POST['description'] ?? '', 2000),
            'price' => $priceCheck['value'],
            'stock' => $stockCheck['value'],
            'image' => $image,
        ];

        if (save_product($pdo, $data, $id)) {
            set_flash('flash_success', 'Product updated.');
            redirect('employee/dashboard.php');
        }
        $errors[] = 'Could not update product.';
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="container staff-layout">
    <?php include __DIR__ . '/../includes/staff_sidebar.php'; ?>

    <div class="staff-content">
        <h1>Edit Product</h1>
        <?php if ($errors): ?>
            <div class="alert alert-error">
                <ul class="error-list">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php include __DIR__ . '/../includes/product_form.php'; ?>
        <form method="post" action="<?= url('employee/delete_products.php') ?>" style="margin-top:16px;" onsubmit="return confirm('Delete this product?');">
            <input type="hidden" name="id" value="<?= $product['id'] ?>">
            <button type="submit" class="btn btn-danger btn-sm">Delete Product</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
