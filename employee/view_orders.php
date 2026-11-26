<?php
require_once __DIR__ . '/../includes/auth.php';

require_staff();

$pageTitle = 'Orders';

$statusFilter = $_GET['status'] ?? '';

$sql = '
    SELECT o.*, u.first_name, u.last_name, u.email
    FROM orders o
    JOIN users u ON u.id = o.user_id
    WHERE 1=1
';
$params = [];

if ($statusFilter && in_array($statusFilter, ['pending', 'processing', 'shipped', 'delivered', 'cancelled'], true)) {
    $sql .= ' AND o.status = ?';
    $params[] = $statusFilter;
}

$sql .= ' ORDER BY o.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="container staff-layout">
    <?php include __DIR__ . '/../includes/staff_sidebar.php'; ?>

    <div class="staff-content">
        <h1>Orders</h1>

        <div class="filters">
            <a href="<?= url('employee/view_orders.php') ?>" class="filter-link <?= !$statusFilter ? 'active' : '' ?>">All</a>
            <?php foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status): ?>
                <a href="<?= url('employee/view_orders.php?status=' . $status) ?>"
                   class="filter-link <?= $statusFilter === $status ? 'active' : '' ?>">
                    <?= ucfirst($status) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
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
                        <td><?= e($order['first_name'] . ' ' . $order['last_name']) ?></td>
                        <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                        <td><?= format_price((float) $order['total_amount']) ?></td>
                        <td><span class="status-badge status-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
                        <td><span class="status-badge status-<?= e($order['payment_status']) ?>"><?= e($order['payment_status']) ?></span></td>
                        <td><a href="<?= url('employee/order_details.php?id=' . $order['id']) ?>" class="text-link">View</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" style="text-align:center;color:var(--text-muted);">No orders found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
