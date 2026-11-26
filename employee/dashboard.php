<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/product_handler.php';

require_staff();

$pageTitle = 'Dashboard';

$stats = [
    'products' => (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
    'orders' => (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'customers' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn(),
    'pending' => (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
];

$recentOrders = $pdo->query('
    SELECT o.*, u.first_name, u.last_name
    FROM orders o
    JOIN users u ON u.id = o.user_id
    ORDER BY o.created_at DESC
    LIMIT 5
')->fetchAll();

$products = $pdo->query('
    SELECT p.*, c.name AS category_name
    FROM products p
    JOIN categories c ON c.id = p.category_id
    ORDER BY p.name ASC
    LIMIT 10
')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="container staff-layout">
    <?php include __DIR__ . '/../includes/staff_sidebar.php'; ?>

    <div class="staff-content">
        <h1>Dashboard</h1>

        <div class="stats-grid">
            <div class="stat-card"><span>Products</span><strong><?= $stats['products'] ?></strong></div>
            <div class="stat-card"><span>Orders</span><strong><?= $stats['orders'] ?></strong></div>
            <div class="stat-card"><span>Customers</span><strong><?= $stats['customers'] ?></strong></div>
            <div class="stat-card"><span>Pending Orders</span><strong><?= $stats['pending'] ?></strong></div>
        </div>

        <div class="page-actions">
            <h2 style="font-size:20px;color:var(--rose-dark);font-family:'Cormorant Garamond',serif;">Recent Orders</h2>
            <a href="<?= url('employee/view_orders.php') ?>" class="text-link">View all</a>
        </div>

        <table class="data-table" style="margin-bottom:32px;">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td><a href="<?= url('employee/order_details.php?id=' . $order['id']) ?>" class="text-link"><?= e($order['order_number']) ?></a></td>
                        <td><?= e($order['first_name'] . ' ' . $order['last_name']) ?></td>
                        <td><?= format_price((float) $order['total_amount']) ?></td>
                        <td><span class="status-badge status-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
                        <td><span class="status-badge status-<?= e($order['payment_status']) ?>"><?= e($order['payment_status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($recentOrders)): ?>
                    <tr><td colspan="5" style="text-align:center;color:var(--text-muted);">No orders yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="page-actions">
            <h2 style="font-size:20px;color:var(--rose-dark);font-family:'Cormorant Garamond',serif;">Products</h2>
            <a href="<?= url('employee/add_products.php') ?>" class="btn btn-primary btn-sm">Add Product</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= e($product['name']) ?></td>
                        <td><?= e($product['category_name']) ?></td>
                        <td><?= format_price((float) $product['price']) ?></td>
                        <td><?= $product['stock'] ?></td>
                        <td>
                            <a href="<?= url('employee/edit_products.php?id=' . $product['id']) ?>" class="text-link">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
