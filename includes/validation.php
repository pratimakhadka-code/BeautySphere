<?php

function sanitize_string(string $value, int $maxLength = 255): string
{
    $value = trim($value);
    $value = strip_tags($value);
    if (strlen($value) > $maxLength) {
        $value = substr($value, 0, $maxLength);
    }
    return $value;
}

function validate_name(string $value, string $label = 'Name'): array
{
    $value = sanitize_string($value, 100);
    if ($value === '') {
        return ['valid' => false, 'value' => $value, 'error' => "{$label} is required."];
    }
    if (!preg_match("/^[a-zA-Z\s.'-]{2,100}$/u", $value)) {
        return ['valid' => false, 'value' => $value, 'error' => "{$label} must be 2–100 characters and contain only letters, spaces, and basic punctuation."];
    }
    return ['valid' => true, 'value' => $value, 'error' => ''];
}

function validate_full_name(string $value): array
{
    $value = sanitize_string($value, 200);
    if ($value === '') {
        return ['valid' => false, 'value' => $value, 'error' => 'Full name is required.'];
    }
    if (!preg_match("/^[a-zA-Z\s.'-]{3,200}$/u", $value)) {
        return ['valid' => false, 'value' => $value, 'error' => 'Full name must be at least 3 characters and use only letters and spaces.'];
    }
    return ['valid' => true, 'value' => $value, 'error' => ''];
}

function validate_email(string $value): array
{
    $value = sanitize_string($value, 255);
    if ($value === '') {
        return ['valid' => false, 'value' => $value, 'error' => 'Email address is required.'];
    }
    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
        return ['valid' => false, 'value' => $value, 'error' => 'Please enter a valid email address.'];
    }
    return ['valid' => true, 'value' => strtolower($value), 'error' => ''];
}

function validate_password(string $value, bool $required = true): array
{
    if ($value === '' && !$required) {
        return ['valid' => true, 'value' => $value, 'error' => ''];
    }
    if (strlen($value) < 8) {
        return ['valid' => false, 'value' => $value, 'error' => 'Password must be at least 8 characters long.'];
    }
    if (!preg_match('/[A-Z]/', $value)) {
        return ['valid' => false, 'value' => $value, 'error' => 'Password must include at least one uppercase letter.'];
    }
    if (!preg_match('/[0-9]/', $value)) {
        return ['valid' => false, 'value' => $value, 'error' => 'Password must include at least one number.'];
    }
    if (!preg_match('/[^a-zA-Z0-9]/', $value)) {
        return ['valid' => false, 'value' => $value, 'error' => 'Password must include at least one special character.'];
    }
    return ['valid' => true, 'value' => $value, 'error' => ''];
}

function validate_phone(string $value, bool $required = true): array
{
    $value = sanitize_string($value, 20);
    $digits = preg_replace('/\D/', '', $value);

    if ($value === '' && !$required) {
        return ['valid' => true, 'value' => $value, 'error' => ''];
    }
    if ($digits === '') {
        return ['valid' => false, 'value' => $value, 'error' => 'Phone number is required.'];
    }
    if (strlen($digits) < 10 || strlen($digits) > 15) {
        return ['valid' => false, 'value' => $value, 'error' => 'Phone number must be 10–15 digits.'];
    }
    return ['valid' => true, 'value' => $digits, 'error' => ''];
}

function validate_address(string $value, bool $required = true): array
{
    $value = sanitize_string($value, 500);
    if ($value === '' && $required) {
        return ['valid' => false, 'value' => $value, 'error' => 'Address is required.'];
    }
    if ($required && strlen($value) < 10) {
        return ['valid' => false, 'value' => $value, 'error' => 'Address must be at least 10 characters.'];
    }
    return ['valid' => true, 'value' => $value, 'error' => ''];
}

function validate_quantity($value, int $max = 99): array
{
    $qty = filter_var($value, FILTER_VALIDATE_INT);
    if ($qty === false || $qty < 1) {
        return ['valid' => false, 'value' => 1, 'error' => 'Quantity must be at least 1.'];
    }
    if ($qty > $max) {
        return ['valid' => false, 'value' => $max, 'error' => "Quantity cannot exceed {$max}."];
    }
    return ['valid' => true, 'value' => (int) $qty, 'error' => ''];
}

function validate_price($value): array
{
    if (!is_numeric($value) || (float) $value < 0) {
        return ['valid' => false, 'value' => 0, 'error' => 'Price must be a positive number.'];
    }
    return ['valid' => true, 'value' => round((float) $value, 2), 'error' => ''];
}

function validate_product_name(string $value): array
{
    $value = sanitize_string($value, 255);
    if (strlen($value) < 2) {
        return ['valid' => false, 'value' => $value, 'error' => 'Product name is required.'];
    }
    return ['valid' => true, 'value' => $value, 'error' => ''];
}

function collect_errors(array $checks): array
{
    $errors = [];
    foreach ($checks as $check) {
        if (!$check['valid'] && $check['error'] !== '') {
            $errors[] = $check['error'];
        }
    }
    return $errors;
}

function validate_registration(array $data): array
{
    $checks = [
        validate_name($data['first_name'] ?? '', 'First name'),
        validate_name($data['last_name'] ?? '', 'Last name'),
        validate_email($data['email'] ?? ''),
        validate_password($data['password'] ?? ''),
        validate_phone($data['phone'] ?? '', false),
        validate_address($data['address'] ?? '', false),
    ];

    $errors = collect_errors($checks);

    if (($data['password'] ?? '') !== ($data['confirm_password'] ?? '')) {
        $errors[] = 'Passwords do not match.';
    }

    return ['errors' => $errors, 'data' => array_column($checks, 'value')];
}

function validate_checkout_shipping(array $data): array
{
    $checks = [
        'name' => validate_full_name($data['shipping_name'] ?? ''),
        'phone' => validate_phone($data['shipping_phone'] ?? ''),
        'address' => validate_address($data['shipping_address'] ?? ''),
    ];

    $errors = collect_errors($checks);

    return [
        'errors' => $errors,
        'data' => [
            'shipping_name' => $checks['name']['value'],
            'shipping_phone' => $checks['phone']['value'],
            'shipping_address' => $checks['address']['value'],
        ],
    ];
}
