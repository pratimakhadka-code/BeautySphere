<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/cart.php';
require_once __DIR__ . '/../includes/esewa.php';

require_customer();

$encodedData = $_GET['data'] ?? '';

if (!$encodedData) {
    set_flash('flash_error', 'Invalid payment response.');
    redirect('customer/cart.php');
}

$payment = esewa_verify_response($encodedData);

if (!$payment || ($payment['status'] ?? '') !== 'COMPLETE') {
    set_flash('flash_error', 'Payment verification failed.');
    redirect('customer/esewa_failure.php');
}

$transactionUuid = $payment['transaction_uuid'] ?? '';
$totalAmount = (float) ($payment['total_amount'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM orders WHERE transaction_uuid = ? AND user_id = ?');
$stmt->execute([$transactionUuid, current_user()['id']]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('flash_error', 'Order not found.');
    redirect('customer/cart.php');
}

if (abs((float) $order['total_amount'] - $totalAmount) > 0.01) {
    set_flash('flash_error', 'Payment amount mismatch.');
    redirect('customer/esewa_failure.php');
}

$statusCheck = esewa_check_status($transactionUuid, $totalAmount);
if (!$statusCheck || ($statusCheck['status'] ?? '') !== 'COMPLETE') {
    set_flash('flash_error', 'Payment could not be confirmed.');
    redirect('customer/esewa_failure.php');
}

if ($order['payment_status'] !== 'paid') {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('
            UPDATE orders SET payment_status = ?, esewa_ref = ? WHERE id = ?
        ');
        $stmt->execute(['paid', $payment['transaction_code'] ?? '', $order['id']]);

        $itemStmt = $pdo->prepare('
            SELECT oi.product_id, oi.quantity
            FROM order_items oi
            WHERE oi.order_id = ?
        ');
        $itemStmt->execute([$order['id']]);
        $orderItems = $itemStmt->fetchAll();

        $stockStmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
        foreach ($orderItems as $item) {
            $stockStmt->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
        }

        clear_cart($pdo, current_user()['id']);
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        set_flash('flash_error', 'Error processing payment.');
        redirect('customer/cart.php');
    }
}

$pageTitle = 'Payment Successful';
require __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="empty-state">
        <h2>Payment Successful</h2>
        <p>Thank you for your order. Your payment has been confirmed.</p>
        <p style="margin-top:12px;">Order number: <strong><?= e($order['order_number']) ?></strong></p>
        <?php if (!empty($payment['transaction_code'])): ?>
            <p style="font-size:14px;color:var(--text-muted);">eSewa reference: <?= e($payment['transaction_code']) ?></p>
        <?php endif; ?>
        <a href="<?= url('customer/shop.php') ?>" class="btn btn-primary" style="margin-top:24px;">Continue Shopping</a>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
