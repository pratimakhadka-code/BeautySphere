<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/cart.php';
require_once __DIR__ . '/../includes/validation.php';

require_customer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('customer/shop.php');
}

$productId = (int) ($_POST['product_id'] ?? 0);
$qtyCheck = validate_quantity($_POST['quantity'] ?? 1, 99);
$user = current_user();

if (!$qtyCheck['valid'] || $productId < 1) {
    set_flash('flash_error', $qtyCheck['error'] ?: 'Invalid product.');
    redirect('customer/shop.php');
}

$stmt = $pdo->prepare('SELECT stock FROM products WHERE id = ?');
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    set_flash('flash_error', 'Product not found.');
    redirect('customer/shop.php');
}

$quantity = min($qtyCheck['value'], (int) $product['stock']);
$maxQty = (int) $product['stock'];
$qtyRecheck = validate_quantity($quantity, $maxQty);

if (!$qtyRecheck['valid']) {
    set_flash('flash_error', $qtyRecheck['error']);
    redirect('customer/product.php?id=' . $productId);
}

if (add_to_cart($pdo, $user['id'], $productId, $quantity)) {
    set_flash('flash_success', 'Item added to cart.');
} else {
    set_flash('flash_error', 'Could not add item to cart.');
}

redirect('customer/product.php?id=' . $productId);
