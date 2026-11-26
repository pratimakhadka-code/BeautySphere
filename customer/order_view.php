<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/product_handler.php';

require_customer();

$id = (int) ($_GET['id'] ?? 0);
$user = current_user();

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $user['id']]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('flash_error', 'Order not found.');
    redirect('customer/orders.php');
}

$itemStmt = $pdo->prepare('
    SELECT oi.*, p.image
    FROM order_items oi
    LEFT JOIN products p ON p.id = oi.product_id
    WHERE oi.order_id = ?
');
$itemStmt->execute([$id]);
$items = $itemStmt->fetchAll();

$pageTitle = 'Order ' . $order['order_number'];

require __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="page-actions">
        <h1 class="section-title" style="text-align:left;margin:0;">Order <?= e($order['order_number']) ?></h1>
        <a href="<?= url('customer/orders.php') ?>" class="text-link">All orders</a>
    </div>

    <div class="order-detail-grid">
        <div class="detail-block panel">
            <h3>Order Details</h3>
            <p>Placed: <?= date('F j, Y g:i A', strtotime($order['created_at'])) ?></p>
            <p>Status: <span class="status-badge status-<?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span></p>
            <p>Payment: <span class="status-badge status-<?= e($order['payment_status']) ?>"><?= e(ucfirst($order['payment_status'])) ?></span></p>
            <?php if ($order['esewa_ref']): ?>
                <p>eSewa ref: <?= e($order['esewa_ref']) ?></p>
            <?php endif; ?>
        </div>
        <div class="detail-block panel">
            <h3>Shipping</h3>
            <p><?= e($order['shipping_name']) ?></p>
            <p><?= e($order['shipping_phone']) ?></p>
            <p><?= e($order['shipping_address']) ?></p>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <div class="cart-product">
                            <?php if ($item['image']): ?>
                                <img src="<?= product_image_url($item['image']) ?>" alt="">
                            <?php endif; ?>
                            <span><?= e($item['product_name']) ?></span>
                        </div>
                    </td>
                    <td><?= format_price((float) $item['price']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= format_price($item['price'] * $item['quantity']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align:right;font-weight:600;">Total</td>
                <td style="font-weight:600;color:var(--rose-dark);"><?= format_price((float) $order['total_amount']) ?></td>
            </tr>
        </tfoot>
    </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
