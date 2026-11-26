<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/esewa.php';

require_customer();

$encodedData = $_GET['data'] ?? '';

if ($encodedData) {
    $payment = esewa_verify_response($encodedData);
    if ($payment && !empty($payment['transaction_uuid'])) {
        $stmt = $pdo->prepare('UPDATE orders SET payment_status = ? WHERE transaction_uuid = ? AND user_id = ?');
        $stmt->execute(['failed', $payment['transaction_uuid'], current_user()['id']]);
    }
}

$pageTitle = 'Payment Failed';
require __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="empty-state">
        <h2>Payment Not Completed</h2>
        <p>Your payment was cancelled or could not be processed. No charges were made.</p>
        <a href="<?= url('customer/checkout.php') ?>" class="btn btn-primary" style="margin-top:24px;">Try Again</a>
        <a href="<?= url('customer/cart.php') ?>" class="btn btn-outline" style="margin-top:12px;margin-left:8px;">Back to Cart</a>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
