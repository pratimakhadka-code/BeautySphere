<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';

require_admin();

$pageTitle = 'Manage Employees';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $firstCheck = validate_name($_POST['first_name'] ?? '', 'First name');
        $lastCheck = validate_name($_POST['last_name'] ?? '', 'Last name');
        $emailCheck = validate_email($_POST['email'] ?? '');
        $phoneCheck = validate_phone($_POST['phone'] ?? '', false);
        $passCheck = validate_password($_POST['password'] ?? '');
        $role = $_POST['role'] ?? 'employee';

        if (!in_array($role, ['employee', 'admin'], true)) {
            $role = 'employee';
        }

        $errors = collect_errors([$firstCheck, $lastCheck, $emailCheck, $phoneCheck, $passCheck]);

        if (empty($errors)) {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$emailCheck['value']]);

            if ($stmt->fetch()) {
                $errors[] = 'Email already in use.';
            } else {
                $hash = password_hash($passCheck['value'], PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('
                    INSERT INTO users (email, password, first_name, last_name, phone, role)
                    VALUES (?, ?, ?, ?, ?, ?)
                ');
                $stmt->execute([
                    $emailCheck['value'],
                    $hash,
                    $firstCheck['value'],
                    $lastCheck['value'],
                    $phoneCheck['value'] ?: null,
                    $role,
                ]);
                set_flash('flash_success', 'Staff member added.');
                redirect('employee/manage_employees.php');
            }
        }
    }

    if ($action === 'delete') {
        $deleteId = (int) ($_POST['user_id'] ?? 0);
        $currentId = current_user()['id'];

        if ($deleteId && $deleteId !== $currentId) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role IN ('employee', 'admin')");
            $stmt->execute([$deleteId]);
            set_flash('flash_success', 'Staff member removed.');
        }

        redirect('employee/manage_employees.php');
    }
}

$staff = $pdo->query("
    SELECT * FROM users WHERE role IN ('employee', 'admin') ORDER BY role DESC, first_name ASC
")->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="container staff-layout">
    <?php include __DIR__ . '/../includes/staff_sidebar.php'; ?>

    <div class="staff-content">
        <h1>Manage Employees</h1>

        <div class="panel" style="margin-bottom:32px;">
            <h2 style="font-size:20px;color:var(--rose-dark);margin-bottom:16px;font-family:'Cormorant Garamond',serif;">Add Staff Member</h2>

            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <ul class="error-list">
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" id="staff-add-form" novalidate>
                <input type="hidden" name="action" value="add">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" required maxlength="100"
                               value="<?= e($_POST['first_name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" name="last_name" id="last_name" required maxlength="100"
                               value="<?= e($_POST['last_name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required maxlength="255"
                               value="<?= e($_POST['email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" maxlength="20"
                               value="<?= e($_POST['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required minlength="8">
                        <p class="field-hint">Uppercase, number, and special character required.</p>
                    </div>
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role">
                            <option value="employee">Employee</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm" style="margin-top:16px;">Add Staff</button>
            </form>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Phone</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($staff as $member): ?>
                    <tr>
                        <td><?= e($member['first_name'] . ' ' . $member['last_name']) ?></td>
                        <td><?= e($member['email']) ?></td>
                        <td><?= e(ucfirst($member['role'])) ?></td>
                        <td><?= e($member['phone'] ?? '-') ?></td>
                        <td>
                            <?php if ($member['id'] !== current_user()['id']): ?>
                                <form method="post" class="inline-form" onsubmit="return confirm('Remove this staff member?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="user_id" value="<?= $member['id'] ?>">
                                    <button type="submit" class="text-link" style="background:none;border:none;cursor:pointer;">Remove</button>
                                </form>
                            <?php else: ?>
                                <span style="font-size:12px;color:var(--text-muted);">You</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
