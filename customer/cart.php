<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/cart.php';
require_once __DIR__ . '/../includes/validation.php';

require_customer();

$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update') {
        $cartId = (int) ($_POST['cart_id'] ?? 0);
        $stmt = $pdo->prepare('
            SELECT ci.id, p.stock
            FROM cart_items ci
            JOIN products p ON p.id = ci.product_id
            WHERE ci.id = ? AND ci.user_id = ?
        ');
        $stmt->execute([$cartId, $user['id']]);
        $row = $stmt->fetch();

        if ($row) {
            $qtyCheck = validate_quantity($_POST['quantity'] ?? 1, (int) $row['stock']);
            if ($qtyCheck['valid']) {
                update_cart_quantity($pdo, $user['id'], $cartId, $qtyCheck['value']);
                set_flash('flash_success', 'Cart updated.');
            } else {
                set_flash('flash_error', $qtyCheck['error']);
            }
        }
    }

    if ($action === 'remove') {
        $cartId = (int) ($_POST['cart_id'] ?? 0);
        remove_from_cart($pdo, $user['id'], $cartId);
        set_flash('flash_success', 'Item removed from cart.');
    }

    redirect('customer/cart.php');
}

$pageTitle = 'Cart';
$items = get_cart_items($pdo, $user['id']);
$total = get_cart_total($items);

$recentOrders = $pdo->prepare('
    SELECT o.*, COUNT(oi.id) AS item_count
    FROM orders o
    LEFT JOIN order_items oi ON oi.order_id = o.id
    WHERE o.user_id = ?
    GROUP BY o.id
    ORDER BY o.created_at DESC
    LIMIT 3
');
$recentOrders->execute([$user['id']]);
$orders = $recentOrders->fetchAll();

require_once __DIR__ . '/../includes/product_handler.php';
require __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="page-actions">
        <h1 class="section-title" style="text-align:left;margin:0;">Your Cart</h1>
        <a href="<?= url('customer/orders.php') ?>" class="text-link">View full order history</a>
    </div>

    <?php if (empty($items)): ?>
        <div class="empty-state">
            <h2>Your cart is empty</h2>
            <p>Browse our collection and add something you love.</p>
            <a href="<?= url('customer/shop.php') ?>" class="btn btn-primary" style="margin-top:20px;">Continue Shopping</a>
        </div>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <div class="cart-product">
                                <img src="<?= product_image_url($item['image']) ?>" alt="">
                                <span><?= e($item['name']) ?></span>
                            </div>
                        </td>
                        <td><?= format_price((float) $item['price']) ?></td>
                        <td>
                            <form method="post" class="inline-form cart-qty-form">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" class="qty-input" data-max="<?= $item['stock'] ?>">
                            </form>
                        </td>
                        <td><?= format_price($item['price'] * $item['quantity']) ?></td>
                        <td>
                            <form method="post" class="inline-form">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                <button type="submit" class="text-link" style="background:none;border:none;cursor:pointer;">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-summary">
            <div class="summary-box">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span><?= format_price($total) ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span><?= format_price($total) ?></span>
                </div>
                <a href="<?= url('customer/checkout.php') ?>" class="btn btn-primary" style="width:100%;margin-top:16px;text-align:center;">Proceed to Checkout</a>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($orders)): ?>
        <section class="cart-orders-section">
            <h2 class="section-title" style="text-align:left;font-size:22px;">Recent Orders</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Date</th>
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
                            <td><?= format_price((float) $order['total_amount']) ?></td>
                            <td><span class="status-badge status-<?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span></td>
                            <td><span class="status-badge status-<?= e($order['payment_status']) ?>"><?= e(ucfirst($order['payment_status'])) ?></span></td>
                            <td><a href="<?= url('customer/order_view.php?id=' . $order['id']) ?>" class="text-link">Details</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p style="margin-top:12px;"><a href="<?= url('customer/orders.php') ?>" class="text-link">See all orders</a></p>
        </section>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll('.cart-qty-form .qty-input').forEach(function (input) {
    input.addEventListener('change', function () {
        var max = parseInt(input.getAttribute('data-max') || '99', 10);
        var val = parseInt(input.value, 10);
        if (isNaN(val) || val < 1) { input.value = 1; return; }
        if (val > max) { input.value = max; }
        input.form.submit();
    });
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
