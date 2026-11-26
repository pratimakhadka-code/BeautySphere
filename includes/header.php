<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/cart.php';

$pageTitle = $pageTitle ?? SITE_NAME;
$user = current_user();
$cartCount = $user && $user['role'] === 'customer' ? get_cart_count($pdo, $user['id']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <?php include __DIR__ . '/logo.php'; ?>
            <nav class="main-nav">
                <a href="<?= url('index.php') ?>">Home</a>
                <a href="<?= url('customer/shop.php') ?>">Shop</a>
                <?php if ($user && $user['role'] === 'customer'): ?>
                    <a href="<?= url('customer/cart.php') ?>">Cart<?php if ($cartCount > 0): ?> (<?= $cartCount ?>)<?php endif; ?></a>
                    <a href="<?= url('customer/orders.php') ?>">Orders</a>
                    <a href="<?= url('customer/logout.php') ?>">Sign Out</a>
                <?php elseif ($user && in_array($user['role'], ['employee', 'admin'], true)): ?>
                    <a href="<?= url('employee/dashboard.php') ?>">Dashboard</a>
                    <a href="<?= url('employee/logout.php') ?>">Sign Out</a>
                <?php else: ?>
                    <a href="<?= url('customer/login.php') ?>">Sign In</a>
                    <a href="<?= url('customer/register.php') ?>" class="nav-cta">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="site-main">
        <?php if ($msg = flash('flash_success')): ?>
            <div class="container"><div class="alert alert-success"><?= e($msg) ?></div></div>
        <?php endif; ?>
        <?php if ($msg = flash('flash_error')): ?>
            <div class="container"><div class="alert alert-error"><?= e($msg) ?></div></div>
        <?php endif; ?>
