<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$user = current_user();
?>
<aside class="staff-sidebar">
    <a href="<?= url('employee/dashboard.php') ?>" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
    <a href="<?= url('employee/add_products.php') ?>" class="<?= in_array($currentPage, ['add_products.php', 'edit_products.php'], true) ? 'active' : '' ?>">Products</a>
    <a href="<?= url('employee/view_orders.php') ?>" class="<?= in_array($currentPage, ['view_orders.php', 'order_details.php'], true) ? 'active' : '' ?>">Orders</a>
    <a href="<?= url('employee/manage_customers.php') ?>" class="<?= $currentPage === 'manage_customers.php' ? 'active' : '' ?>">Customers</a>
    <?php if ($user['role'] === 'admin'): ?>
        <a href="<?= url('employee/manage_employees.php') ?>" class="<?= $currentPage === 'manage_employees.php' ? 'active' : '' ?>">Employees</a>
    <?php endif; ?>
    <a href="<?= url('index.php') ?>">View Store</a>
    <a href="<?= url('employee/logout.php') ?>">Sign Out</a>
</aside>
