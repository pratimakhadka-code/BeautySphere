<?php
/**
 * Run: php database/generate_orders_seed.php
 */

$lines = [];
$lines[] = '-- Cart items and order history for demo customers';
$lines[] = 'USE beautysphere;';
$lines[] = '';

$customers = [
    'akraj.bhattarai@gmail.com',
    'sunita.rimal@gmail.com',
    'pramisha.khanal@gmail.com',
    'shila.thapa@gmail.com',
    'abhinav.sapkota@gmail.com',
];

$carts = [
    'akraj.bhattarai@gmail.com' => [
        ['LAKME Sun Expert SPF 50 PA+++ Ultra Matte Lotion - 50ml (IN)', 2],
        ['Minimalist 10% Vitamin B5 Gel Face Moisturizer - 50gm', 1],
    ],
    'sunita.rimal@gmail.com' => [
        ['Pilgrim 3% Redensyl & 4% Anagain Advanced Hair Growth Serum - 50ml', 1],
    ],
    'pramisha.khanal@gmail.com' => [
        ['Beauty Of Joseon Glow Serum Propolis+ Niacinamide - 30ml (Clearance)', 1],
        ['Bare Anatomy Anti Dandruff Shampoo - 250ml', 2],
    ],
];

$orders = [
    [
        'email' => 'akraj.bhattarai@gmail.com',
        'number' => 'BS250529AK001',
        'status' => 'delivered',
        'payment' => 'paid',
        'ref' => 'ESW0001AK',
        'items' => [
            ['LAKME Sun Expert SPF 50 PA+++ Ultra Matte Lotion - 50ml (IN)', 1],
            ['Minimalist Light Fluid Sunscreen SPF 50 PA++++ 50ml', 1],
        ],
        'days_ago' => 14,
    ],
    [
        'email' => 'sunita.rimal@gmail.com',
        'number' => 'BS250520SR002',
        'status' => 'shipped',
        'payment' => 'paid',
        'ref' => 'ESW0002SR',
        'items' => [
            ['Buy Plum BodyLovin\' Vanilla Caramello Eau De Parfum 50ml  and get Plum body lovin\' vanilla caramello body lotion 90 ml For free', 1],
        ],
        'days_ago' => 9,
    ],
    [
        'email' => 'pramisha.khanal@gmail.com',
        'number' => 'BS250515PK003',
        'status' => 'processing',
        'payment' => 'paid',
        'ref' => 'ESW0003PK',
        'items' => [
            ['Beauty Of Joseon Glow Serum Propolis+ Niacinamide - 30ml (Clearance)', 2],
        ],
        'days_ago' => 14,
    ],
    [
        'email' => 'shila.thapa@gmail.com',
        'number' => 'BS250528ST004',
        'status' => 'pending',
        'payment' => 'unpaid',
        'ref' => null,
        'items' => [
            ['Mamaearth Rice Water Combo', 1],
        ],
        'days_ago' => 1,
    ],
    [
        'email' => 'abhinav.sapkota@gmail.com',
        'number' => 'BS250510AS005',
        'status' => 'delivered',
        'payment' => 'paid',
        'ref' => 'ESW0005AS',
        'items' => [
            ['Bare Anatomy Anti Dandruff Shampoo - 250ml', 1],
            ['UV Doux SPF 50 PA+++ Lightweight Sunscreen Gel – No White Cast, Water Resistant & Non-Comedogenic | Broad Spectrum Protection for Face & Body', 1],
        ],
        'days_ago' => 19,
    ],
    [
        'email' => 'abhinav.sapkota@gmail.com',
        'number' => 'BS250525AS006',
        'status' => 'cancelled',
        'payment' => 'failed',
        'ref' => null,
        'items' => [
            ['Dot & Key Strawberry Dew Tinted Sunscreen SPF 50+ Pa++++ - 02 Warm Ivory', 1],
        ],
        'days_ago' => 4,
    ],
];

foreach ($carts as $email => $items) {
    $emailEsc = addslashes($email);
    foreach ($items as $item) {
        $nameEsc = addslashes($item[0]);
        $qty = (int) $item[1];
        $lines[] = "INSERT INTO cart_items (user_id, product_id, quantity)";
        $lines[] = "SELECT u.id, p.id, {$qty} FROM users u, products p";
        $lines[] = "WHERE u.email = '{$emailEsc}' AND p.name = '{$nameEsc}'";
        $lines[] = "ON DUPLICATE KEY UPDATE quantity = {$qty};";
        $lines[] = '';
    }
}

foreach ($orders as $o) {
    $emailEsc = addslashes($o['email']);
    $numEsc = addslashes($o['number']);
    $ref = $o['ref'] ? "'" . addslashes($o['ref']) . "'" : 'NULL';
    $days = (int) $o['days_ago'];

    $lines[] = "INSERT INTO orders (user_id, order_number, total_amount, status, payment_status, esewa_ref, shipping_name, shipping_phone, shipping_address, created_at)";
    $lines[] = "SELECT u.id, '{$numEsc}', 0, '{$o['status']}', '{$o['payment']}', {$ref},";
    $lines[] = "CONCAT(u.first_name, ' ', u.last_name), u.phone, u.address,";
    $lines[] = "DATE_SUB(NOW(), INTERVAL {$days} DAY)";
    $lines[] = "FROM users u WHERE u.email = '{$emailEsc}';";
    $lines[] = '';

    foreach ($o['items'] as $item) {
        $nameEsc = addslashes($item[0]);
        $qty = (int) $item[1];
        $lines[] = "INSERT INTO order_items (order_id, product_id, product_name, quantity, price)";
        $lines[] = "SELECT o.id, p.id, p.name, {$qty}, p.price";
        $lines[] = "FROM orders o";
        $lines[] = "JOIN users u ON u.id = o.user_id";
        $lines[] = "JOIN products p ON p.name = '{$nameEsc}'";
        $lines[] = "WHERE o.order_number = '{$numEsc}' AND u.email = '{$emailEsc}';";
        $lines[] = '';
    }

    $lines[] = "UPDATE orders o SET total_amount = (";
    $lines[] = "  SELECT COALESCE(SUM(oi.price * oi.quantity), 0) FROM order_items oi WHERE oi.order_id = o.id";
    $lines[] = ") WHERE o.order_number = '{$numEsc}';";
    $lines[] = '';
}

file_put_contents(__DIR__ . '/seed_orders.sql', implode("\n", $lines));
echo "Generated seed_orders.sql\n";
