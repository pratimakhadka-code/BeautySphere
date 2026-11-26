<?php

require_once __DIR__ . '/../config/config.php';

function product_image_url(?string $image): string
{
    if ($image && $image !== 'placeholder.svg') {
        $paths = [
            'assets/images/' . $image,
            'assets/uploads/' . $image,
        ];
        foreach ($paths as $path) {
            if (file_exists(__DIR__ . '/../' . $path)) {
                return url($path);
            }
        }
    }
    return url('assets/images/placeholder.svg');
}

function handle_product_upload(?array $file, ?string $currentImage = null): ?string
{
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $currentImage;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowed, true)) {
        return null;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'product_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
    $dest = __DIR__ . '/../assets/uploads/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return null;
    }

    return $filename;
}

function save_product(PDO $pdo, array $data, ?int $id = null): bool
{
    if ($id) {
        $stmt = $pdo->prepare('
            UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, image = ?, stock = ?
            WHERE id = ?
        ');
        return $stmt->execute([
            $data['category_id'],
            $data['name'],
            $data['description'],
            $data['price'],
            $data['image'],
            $data['stock'],
            $id,
        ]);
    }

    $stmt = $pdo->prepare('
        INSERT INTO products (category_id, name, description, price, image, stock)
        VALUES (?, ?, ?, ?, ?, ?)
    ');
    return $stmt->execute([
        $data['category_id'],
        $data['name'],
        $data['description'],
        $data['price'],
        $data['image'],
        $data['stock'],
    ]);
}

function delete_product(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->rowCount() > 0;
}

function get_categories(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
}

function render_rating(?float $rating): string
{
    if ($rating === null) {
        return '';
    }
    $rating = max(0, min(5, (float) $rating));
    $full = (int) floor($rating);
    $half = ($rating - $full) >= 0.5 ? 1 : 0;
    $empty = 5 - $full - $half;

    $html = '<span class="product-rating" aria-label="Rating ' . number_format($rating, 1) . ' out of 5">';
    for ($i = 0; $i < $full; $i++) {
        $html .= '<span class="star star-full"></span>';
    }
    if ($half) {
        $html .= '<span class="star star-half"></span>';
    }
    for ($i = 0; $i < $empty; $i++) {
        $html .= '<span class="star star-empty"></span>';
    }
    $html .= '<span class="rating-value">' . number_format($rating, 1) . '</span></span>';

    return $html;
}
