<?php

function get_cart_items(PDO $pdo, int $userId): array
{
    $stmt = $pdo->prepare('
        SELECT ci.id AS cart_id, ci.quantity, p.id, p.name, p.price, p.image, p.stock
        FROM cart_items ci
        JOIN products p ON p.id = ci.product_id
        WHERE ci.user_id = ?
        ORDER BY ci.created_at DESC
    ');
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function get_cart_count(PDO $pdo, int $userId): int
{
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?');
    $stmt->execute([$userId]);
    return (int) $stmt->fetchColumn();
}

function get_cart_total(array $items): float
{
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function add_to_cart(PDO $pdo, int $userId, int $productId, int $quantity = 1): bool
{
    $stmt = $pdo->prepare('SELECT stock FROM products WHERE id = ?');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product || $product['stock'] < 1) {
        return false;
    }

    $stmt = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?');
    $stmt->execute([$userId, $productId]);
    $existing = $stmt->fetch();

    $newQty = $quantity + ($existing['quantity'] ?? 0);
    if ($newQty > $product['stock']) {
        $newQty = $product['stock'];
    }

    if ($existing) {
        $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE id = ?');
        $stmt->execute([$newQty, $existing['id']]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $productId, $newQty]);
    }

    return true;
}

function update_cart_quantity(PDO $pdo, int $userId, int $cartId, int $quantity): bool
{
    if ($quantity < 1) {
        return remove_from_cart($pdo, $userId, $cartId);
    }

    $stmt = $pdo->prepare('
        SELECT ci.id, p.stock
        FROM cart_items ci
        JOIN products p ON p.id = ci.product_id
        WHERE ci.id = ? AND ci.user_id = ?
    ');
    $stmt->execute([$cartId, $userId]);
    $item = $stmt->fetch();

    if (!$item) {
        return false;
    }

    $qty = min($quantity, $item['stock']);
    $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE id = ?');
    $stmt->execute([$qty, $cartId]);
    return true;
}

function remove_from_cart(PDO $pdo, int $userId, int $cartId): bool
{
    $stmt = $pdo->prepare('DELETE FROM cart_items WHERE id = ? AND user_id = ?');
    $stmt->execute([$cartId, $userId]);
    return $stmt->rowCount() > 0;
}

function clear_cart(PDO $pdo, int $userId): void
{
    $stmt = $pdo->prepare('DELETE FROM cart_items WHERE user_id = ?');
    $stmt->execute([$userId]);
}
