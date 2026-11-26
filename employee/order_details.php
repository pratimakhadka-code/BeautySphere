<?php
require_once __DIR__ . '/../includes/auth.php';

require_staff();

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('
    SELECT o.*, u.first_name, u.last_name, u.email, u.phone AS user_phone
    FROM orders o
    JOIN users u ON u.id = o.user_id
    WHERE o.id = ?
');
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('flash_error', 'Order not found.');
    redirect('employee/view_orders.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newStatus = $_POST['status'] ?? '';
    $allowed = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

    if (in_array($newStatus, $allowed, true)) {
        $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$newStatus, $id]);
        set_flash('flash_success', 'Order status updated.');
        redirect('employee/order_details.php?id=' . $id);
    }
}

$itemStmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ?');
$itemStmt->execute([$id]);
$items = $itemStmt->fetchAll();

$pageTitle = 'Order ' . $order['order_number'];

require __DIR__ . '/../includes/header.php';
?>

<div class="container staff-layout">
    <?php include __DIR__ . '/../includes/staff_sidebar.php'; ?>

    <div class="staff-content">
        <div class="page-actions">
            <h1>Order <?= e($order['order_number']) ?></h1>
            <a href="<?= url('employee/view_orders.php') ?>" class="text-link">Back to orders</a>
        </div>

        <div class="order-detail-grid">
            <div class="detail-block panel">
                <h3>Customer</h3>
                <p><?= e($order['first_name'] . ' ' . $order['last_name']) ?></p>
                <p><?= e($order['email']) ?></p>
            </div>
            <div class="detail-block panel">
                <h3>Shipping</h3>
                <p><?= e($order['shipping_name']) ?></p>
                <p><?= e($order['shipping_phone']) ?></p>
                <p><?= e($order['shipping_address']) ?></p>
            </div>
            <div class="detail-block panel">
                <h3>Payment</h3>
                <p>Method: <?= e(ucfirst($order['payment_method'])) ?></p>
                <p>Status: <span class="status-badge status-<?= e($order['payment_status']) ?>"><?= e($order['payment_status']) ?></span></p>
                <?php if ($order['esewa_ref']): ?>
                    <p>eSewa ref: <?= e($order['esewa_ref']) ?></p>
                <?php endif; ?>
                <p>Total: <?= format_price((float) $order['total_amount']) ?></p>
            </div>
            <div class="detail-block panel">
                <h3>Update Status</h3>
                <form method="post">
                    <div class="form-group">
                        <select name="status">
                            <?php foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status): ?>
                                <option value="<?= $status ?>" <?= $order['status'] === $status ? 'selected' : '' ?>>
                                    <?= ucfirst($status) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                </form>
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
                        <td><?= e($item['product_name']) ?></td>
                        <td><?= format_price((float) $item['price']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= format_price($item['price'] * $item['quantity']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
