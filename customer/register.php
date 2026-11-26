<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';

if (is_logged_in()) {
    redirect('index.php');
}

$pageTitle = 'Register';
$errors = [];
$old = $_POST ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = validate_registration($_POST);

    if (!empty($result['errors'])) {
        $errors = $result['errors'];
    } else {
        $firstName = validate_name($_POST['first_name'] ?? '', 'First name')['value'];
        $lastName = validate_name($_POST['last_name'] ?? '', 'Last name')['value'];
        $email = validate_email($_POST['email'] ?? '')['value'];
        $phone = validate_phone($_POST['phone'] ?? '', false)['value'];
        $address = validate_address($_POST['address'] ?? '', false)['value'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('
                INSERT INTO users (email, password, first_name, last_name, phone, address, role)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([$email, $hash, $firstName, $lastName, $phone ?: null, $address ?: null, 'customer']);

            $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
            $stmt->execute([$email]);
            login_user($stmt->fetch());

            set_flash('flash_success', 'Account created successfully.');
            redirect('customer/shop.php');
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="container form-page">
    <h1>Create Account</h1>
    <p class="form-subtitle">Join Beautysphere to shop and save your cart</p>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <ul class="error-list">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" id="register-form" novalidate>
        <div class="form-group">
            <label for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name" required maxlength="100"
                   value="<?= e($old['first_name'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" required maxlength="100"
                   value="<?= e($old['last_name'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required maxlength="255"
                   value="<?= e($old['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" maxlength="20"
                   value="<?= e($old['phone'] ?? '') ?>" placeholder="10-digit mobile number">
        </div>
        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address" maxlength="500"><?= e($old['address'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required minlength="8"
                   autocomplete="new-password">
            <p class="field-hint">At least 8 characters with uppercase, number, and special character.</p>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required autocomplete="new-password">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Register</button>
        </div>
    </form>

    <p class="form-footer">
        Already have an account? <a href="<?= url('customer/login.php') ?>">Sign in</a>
    </p>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
