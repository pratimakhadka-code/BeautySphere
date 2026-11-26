<?php
require_once __DIR__ . '/../includes/auth.php';

require_staff();

$pageTitle = 'Customers';

$customers = $pdo->query("
    SELECT u.*, COUNT(DISTINCT o.id) AS order_count
    FROM users u
    LEFT JOIN orders o ON o.user_id = u.id
    WHERE u.role = 'customer'
    GROUP BY u.id
    ORDER BY u.created_at DESC
")->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="container staff-layout">
    <?php include __DIR__ . '/../includes/staff_sidebar.php'; ?>

    <div class="staff-content">
        <h1>Customers</h1>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Orders</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td><?= e($customer['first_name'] . ' ' . $customer['last_name']) ?></td>
                        <td><?= e($customer['email']) ?></td>
                        <td><?= e($customer['phone'] ?? '-') ?></td>
                        <td><?= $customer['order_count'] ?></td>
                        <td><?= date('M j, Y', strtotime($customer['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($customers)): ?>
                    <tr><td colspan="5" style="text-align:center;color:var(--text-muted);">No customers yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
