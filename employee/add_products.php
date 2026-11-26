<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/product_handler.php';
require_once __DIR__ . '/../includes/validation.php';

require_staff();

$pageTitle = 'Add Product';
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

    $image = handle_product_upload($_FILES['image'] ?? null) ?? 'placeholder.svg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE && $image === null) {
        $errors[] = 'Invalid image file. Use JPEG, PNG, or WebP.';
    }

    if (empty($errors)) {
        $data = [
            'category_id' => $categoryId,
            'name' => $nameCheck['value'],
            'description' => sanitize_string($_POST['description'] ?? '', 2000),
            'price' => $priceCheck['value'],
            'stock' => $stockCheck['value'],
            'image' => $image ?? 'placeholder.svg',
        ];

        if (save_product($pdo, $data)) {
            set_flash('flash_success', 'Product added successfully.');
            redirect('employee/dashboard.php');
        }
        $errors[] = 'Could not add product.';
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="container staff-layout">
    <?php include __DIR__ . '/../includes/staff_sidebar.php'; ?>

    <div class="staff-content">
        <h1>Add Product</h1>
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
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
