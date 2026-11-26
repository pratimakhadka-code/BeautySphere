<?php
/**
 * Run once: php database/generate_enhancements.php
 * Generates database/seed_enhancements.sql
 */

$json = json_decode(file_get_contents(__DIR__ . '/scraped_products.json'), true);

function detect_category_id(string $name): int
{
    $n = strtolower($name);

    if (preg_match('/\b(shampoo|conditioner|hair|redensyl|anagain|scalp|dandruff)\b/', $n)) {
        return 3;
    }
    if (preg_match('/\b(lipstick|mascara|foundation|makeup|blush|concealer|primer|tinted|kajal|eyeliner|lip|compact|palette)\b/', $n)) {
        return 2;
    }
    if (preg_match('/\b(parfum|perfume|fragrance|eau de|body mist|colognes|edp|edt)\b/', $n)) {
        return 4;
    }
    if (preg_match('/\b(body lotion|body butter|body scrub|hand cream|body wash|deodorant|personal)\b/', $n)) {
        return 5;
    }
    if (preg_match('/\b(brush|roller|tool|applicator|sponge|curler)\b/', $n) && !preg_match('/\b(brush set)\b/', $n) === 0) {
        if (preg_match('/\b(brush|roller|tool)\b/', $n)) {
            return 6;
        }
    }
    if (preg_match('/\b(combo)\b/', $n) && preg_match('/\b(rice water|hair)\b/', $n)) {
        return 3;
    }
    if (preg_match('/\b(combo)\b/', $n)) {
        return 1;
    }

    return 1;
}

function build_description(string $name, int $categoryId): string
{
    $n = strtolower($name);
    $brand = trim(explode(' ', $name)[0]);

    if (str_contains($n, 'sunscreen') || str_contains($n, 'spf')) {
        return "Broad-spectrum sun protection with a comfortable finish. {$brand} formula helps shield skin from daily UV exposure while feeling lightweight on the skin.";
    }
    if (str_contains($n, 'serum') && str_contains($n, 'hair')) {
        return "Targeted hair care serum designed to support stronger-looking strands. Apply to the scalp as directed for a nourishing daily routine.";
    }
    if (str_contains($n, 'serum')) {
        return "Concentrated face serum for your daily skincare routine. Absorbs quickly to deliver active ingredients where your skin needs them most.";
    }
    if (str_contains($n, 'shampoo')) {
        return "Gentle cleansing shampoo that leaves hair feeling fresh and manageable. Suitable for regular use as part of a balanced haircare routine.";
    }
    if (str_contains($n, 'parfum') || str_contains($n, 'perfume') || str_contains($n, 'eau de')) {
        return "A refined fragrance with lasting presence. Ideal for everyday wear or special occasions.";
    }
    if (str_contains($n, 'moisturizer') || str_contains($n, 'cream')) {
        return "Hydrating formula that helps restore comfort to the skin. Use morning or evening after cleansing for best results.";
    }
    if (str_contains($n, 'cleanser') || str_contains($n, 'wash')) {
        return "Daily cleanser that removes impurities without stripping the skin. Rinse thoroughly and follow with your preferred moisturizer.";
    }
    if (str_contains($n, 'combo')) {
        return "Curated bundle combining complementary products for a complete routine. Great value for building or refreshing your regimen.";
    }
    if (str_contains($n, 'lipstick') || str_contains($n, 'lip')) {
        return "Rich color payoff with a comfortable wear. Apply directly or layer for your desired intensity.";
    }

    $labels = [1 => 'skincare', 2 => 'makeup', 3 => 'haircare', 4 => 'fragrance', 5 => 'personal care', 6 => 'beauty tools'];
    $type = $labels[$categoryId] ?? 'beauty';

    return "Quality {$type} product from {$brand}. Formulated for everyday use and selected for performance and value.";
}

$lines = [];
$lines[] = '-- BeautySphere enhancements (generated)';
$lines[] = 'USE beautysphere;';
$lines[] = '';
$lines[] = "UPDATE categories SET name = 'Personal Care', slug = 'personal-care' WHERE id = 5;";
$lines[] = "UPDATE categories SET name = 'Beauty Tools', slug = 'beauty-tools' WHERE id = 6;";
$lines[] = '';
$lines[] = 'ALTER TABLE products ADD COLUMN IF NOT EXISTS rating DECIMAL(2,1) NOT NULL DEFAULT 4.5;';
$lines[] = 'ALTER TABLE products ADD COLUMN IF NOT EXISTS sales_count INT NOT NULL DEFAULT 0;';
$lines[] = '';

$passwordHash = password_hash('Customer@123', PASSWORD_DEFAULT);
$empHash = password_hash('Staff@123', PASSWORD_DEFAULT);
$adminHash = '$2y$10$HBO93Y6kd5GQrurTYEXT7OpCmjB1jeLd1pXn1h9blSCtYvnGA5qKm';

$i = 0;
foreach ($json as $p) {
    $i++;
    $catId = detect_category_id($p['name']);
    $desc = addslashes(build_description($p['name'], $catId));
    $name = addslashes($p['name']);
    $rating = number_format(3.8 + (crc32($p['name']) % 13) / 10, 1);
    $sales = 15 + (crc32($p['image']) % 120);

    $lines[] = "UPDATE products SET category_id = {$catId}, description = '{$desc}', rating = {$rating}, sales_count = {$sales} WHERE name = '{$name}';";
}

$lines[] = '';
$lines[] = '-- Demo customers (password: Customer@123)';
$customers = [
    ['Akraj', 'Bhattarai', 'akraj.bhattarai@gmail.com', '9841234567', 'Baluwatar, Kathmandu'],
    ['Sunita', 'Rimal', 'sunita.rimal@gmail.com', '9851122334', 'Lakeside, Pokhara'],
    ['Pramisha', 'Khanal', 'pramisha.khanal@gmail.com', '9809988776', 'Bharatpur, Chitwan'],
    ['Shila', 'Thapa', 'shila.thapa@gmail.com', '9817654321', 'Itahari, Sunsari'],
    ['Abhinav', 'Sapkota', 'abhinav.sapkota@gmail.com', '9823456789', 'Jhamsikhel, Lalitpur'],
];

foreach ($customers as $c) {
    $lines[] = "INSERT INTO users (email, password, first_name, last_name, phone, address, role) VALUES";
    $lines[] = "('{$c[2]}', '{$passwordHash}', '{$c[0]}', '{$c[1]}', '{$c[3]}', '{$c[4]}', 'customer')";
    $lines[] = "ON DUPLICATE KEY UPDATE first_name = VALUES(first_name);";
}

$lines[] = '';
$lines[] = '-- Additional staff (password: Staff@123)';
$staff = [
    ['Nisha', 'Gurung', 'nisha.gurung@beautysphere.com', '9801112233', 'employee'],
    ['Rajan', 'Shrestha', 'rajan.shrestha@beautysphere.com', '9802223344', 'employee'],
    ['Priya', 'Maharjan', 'priya.maharjan@beautysphere.com', '9803334455', 'admin'],
];

foreach ($staff as $s) {
    $lines[] = "INSERT INTO users (email, password, first_name, last_name, phone, role) VALUES";
    $lines[] = "('{$s[2]}', '{$empHash}', '{$s[0]}', '{$s[1]}', '{$s[3]}', '{$s[4]}')";
    $lines[] = "ON DUPLICATE KEY UPDATE first_name = VALUES(first_name);";
}

file_put_contents(__DIR__ . '/seed_enhancements.sql', implode("\n", $lines));
echo "Generated seed_enhancements.sql with " . count($json) . " product updates.\n";
