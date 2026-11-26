<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/cart.php';
require_once __DIR__ . '/../includes/esewa.php';
require_once __DIR__ . '/../includes/validation.php';

require_customer();

$user = current_user();
$items = get_cart_items($pdo, $user['id']);
$total = get_cart_total($items);

if (empty($items)) {
    set_flash('flash_error', 'Your cart is empty.');
    redirect('customer/cart.php');
}

$pageTitle = 'Checkout';
$esewaForm = null;
$errors = [];
$old = $_POST ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validated = validate_checkout_shipping($_POST);

    if (!empty($validated['errors'])) {
        $errors = $validated['errors'];
    } else {
        $name = $validated['data']['shipping_name'];
        $phone = $validated['data']['shipping_phone'];
        $address = $validated['data']['shipping_address'];

        foreach ($items as $item) {
            if ($item['quantity'] > $item['stock']) {
                set_flash('flash_error', 'Insufficient stock for ' . $item['name']);
                redirect('customer/cart.php');
            }
        }

        $transactionUuid = generate_transaction_uuid();
        $orderNumber = generate_order_number();

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('
                INSERT INTO orders (user_id, order_number, total_amount, transaction_uuid, shipping_name, shipping_phone, shipping_address)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([$user['id'], $orderNumber, $total, $transactionUuid, $name, $phone, $address]);
            $orderId = (int) $pdo->lastInsertId();

            $itemStmt = $pdo->prepare('
                INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
                VALUES (?, ?, ?, ?, ?)
            ');

            foreach ($items as $item) {
                $itemStmt->execute([$orderId, $item['id'], $item['name'], $item['quantity'], $item['price']]);
            }

            $pdo->commit();

            $order = [
                'total_amount' => $total,
                'transaction_uuid' => $transactionUuid,
            ];

            $esewaForm = [
                'action' => ESEWA_FORM_URL,
                'fields' => esewa_build_payment($order),
                'order_number' => $orderNumber,
            ];
        } catch (Exception $e) {
            $pdo->rollBack();
            set_flash('flash_error', 'Could not create order. Please try again.');
            redirect('customer/checkout.php');
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1 class="section-title" style="text-align:left;">Checkout</h1>

    <?php if ($esewaForm): ?>
        <div class="panel" style="max-width:520px;margin:0 auto;text-align:center;">
            <h2>Redirecting to eSewa</h2>
            <p style="color:var(--text-muted);margin-bottom:20px;">Order <?= e($esewaForm['order_number']) ?> — <?= format_price($total) ?></p>
            <p style="font-size:14px;color:var(--text-muted);margin-bottom:24px;">
                Use test credentials: eSewa ID 9806800002, Password Nepal@123, MPIN 1122
            </p>
            <form id="esewa-form" action="<?= e($esewaForm['action']) ?>" method="POST">
                <?php foreach ($esewaForm['fields'] as $key => $value): ?>
                    <input type="hidden" name="<?= e($key) ?>" value="<?= e((string) $value) ?>">
                <?php endforeach; ?>
                <button type="submit" class="btn btn-primary">Pay with eSewa</button>
            </form>
        </div>
        <script>document.getElementById('esewa-form').submit();</script>
    <?php else: ?>
        <?php if ($errors): ?>
            <div class="alert alert-error">
                <ul class="error-list">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="checkout-grid">
            <div class="panel">
                <h2>Shipping Details</h2>
                <form method="post" id="checkout-form" novalidate>
                    <div class="form-group">
                        <label for="shipping_name">Full Name</label>
                        <input type="text" id="shipping_name" name="shipping_name" required maxlength="200"
                               value="<?= e($old['shipping_name'] ?? trim($user['first_name'] . ' ' . $user['last_name'])) ?>">
                    </div>
                    <div class="form-group">
                        <label for="shipping_phone">Phone</label>
                        <input type="tel" id="shipping_phone" name="shipping_phone" required maxlength="20"
                               value="<?= e($old['shipping_phone'] ?? $user['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="shipping_address">Address</label>
                        <textarea id="shipping_address" name="shipping_address" required maxlength="500"><?= e($old['shipping_address'] ?? $user['address'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Place Order & Pay</button>
                </form>
            </div>

            <div class="panel">
                <h2>Order Summary</h2>
                <?php foreach ($items as $item): ?>
                    <div class="summary-row">
                        <span><?= e($item['name']) ?> x <?= $item['quantity'] ?></span>
                        <span><?= format_price($item['price'] * $item['quantity']) ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="summary-row total">
                    <span>Total</span>
                    <span><?= format_price($total) ?></span>
                </div>
                <div class="payment-note">
                    Payment via eSewa sandbox. You will be redirected to complete payment after placing your order.
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
