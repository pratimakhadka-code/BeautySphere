<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/product_handler.php';

require_customer();

$user = current_user();
$pageTitle = 'Order History';

$stmt = $pdo->prepare('
    SELECT o.*, COUNT(oi.id) AS item_count
    FROM orders o
    LEFT JOIN order_items oi ON oi.order_id = o.id
    WHERE o.user_id = ?
    GROUP BY o.id
    ORDER BY o.created_at DESC
');
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="page-actions">
        <h1 class="section-title" style="text-align:left;margin:0;">Order History</h1>
        <a href="<?= url('customer/cart.php') ?>" class="text-link">Back to Cart</a>
    </div>

    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <h2>No orders yet</h2>
            <p>When you place an order, it will appear here with status and payment details.</p>
            <a href="<?= url('customer/shop.php') ?>" class="btn btn-primary" style="margin-top:20px;">Start Shopping</a>
        </div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= e($order['order_number']) ?></td>
                        <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                        <td><?= (int) $order['item_count'] ?></td>
                        <td><?= format_price((float) $order['total_amount']) ?></td>
                        <td><span class="status-badge status-<?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span></td>
                        <td><span class="status-badge status-<?= e($order['payment_status']) ?>"><?= e(ucfirst($order['payment_status'])) ?></span></td>
                        <td><a href="<?= url('customer/order_view.php?id=' . $order['id']) ?>" class="text-link">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
