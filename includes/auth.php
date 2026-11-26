<?php

require_once __DIR__ . '/../config/config.php';

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    static $user = null;

    if ($user === null) {
        global $pdo;
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;

        if (!$user) {
            unset($_SESSION['user_id']);
        }
    }

    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function require_login(string $redirect = 'customer/login.php'): void
{
    if (!is_logged_in()) {
        $_SESSION['flash_error'] = 'Please sign in to continue.';
        redirect($redirect);
    }
}

function require_customer(): void
{
    require_login();
    $user = current_user();
    if ($user['role'] !== 'customer') {
        redirect('index.php');
    }
}

function require_staff(): void
{
    require_login('employee/login.php');
    $user = current_user();
    if (!in_array($user['role'], ['employee', 'admin'], true)) {
        redirect('index.php');
    }
}

function require_admin(): void
{
    require_staff();
    if (current_user()['role'] !== 'admin') {
        $_SESSION['flash_error'] = 'Admin access required.';
        redirect('employee/dashboard.php');
    }
}

function login_user(array $user): void
{
    $_SESSION['user_id'] = $user['id'];
}

function logout_user(): void
{
    unset($_SESSION['user_id']);
    session_regenerate_id(true);
}

function flash(string $key): ?string
{
    if (!empty($_SESSION[$key])) {
        $message = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $message;
    }
    return null;
}

function set_flash(string $key, string $message): void
{
    $_SESSION[$key] = $message;
}
