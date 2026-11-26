<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';

if (is_logged_in() && in_array(current_user()['role'], ['employee', 'admin'], true)) {
    redirect('employee/dashboard.php');
}

$pageTitle = 'Staff Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailCheck = validate_email($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$emailCheck['valid']) {
        $error = $emailCheck['error'];
    } elseif ($password === '') {
        $error = 'Password is required.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND role IN (?, ?)');
        $stmt->execute([$emailCheck['value'], 'employee', 'admin']);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            login_user($user);
            redirect('employee/dashboard.php');
        }

        $error = 'Invalid credentials.';
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="container form-page">
    <h1>Staff Login</h1>
    <p class="form-subtitle">Employee and admin access</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" id="staff-login-form" novalidate>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required maxlength="255"
                   value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Sign In</button>
        </div>
    </form>

    <p class="form-footer">
        <a href="<?= url('customer/login.php') ?>">Customer login</a>
    </p>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
