<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/product_handler.php';

require_staff();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('employee/dashboard.php');
}

$id = (int) ($_POST['id'] ?? 0);

if ($id && delete_product($pdo, $id)) {
    set_flash('flash_success', 'Product deleted.');
} else {
    set_flash('flash_error', 'Could not delete product.');
}

redirect('employee/dashboard.php');
