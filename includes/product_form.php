<?php
$product = $product ?? null;
$categories = $categories ?? [];
$action = $action ?? '';
?>
<form method="post" enctype="multipart/form-data" class="panel" id="product-form" novalidate>
    <div class="form-grid">
        <div class="form-group full-width">
            <label for="name">Product Name</label>
            <input type="text" id="name" name="name" value="<?= e($product['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" required>
                <option value="">Select category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="price">Price (Rs.)</label>
            <input type="number" id="price" name="price" step="0.01" min="0" value="<?= e($product['price'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0" value="<?= e($product['stock'] ?? '0') ?>" required>
        </div>
        <div class="form-group full-width">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?= e($product['description'] ?? '') ?></textarea>
        </div>
        <div class="form-group full-width">
            <label for="image">Product Image</label>
            <input type="file" id="image" name="image" accept="image/*">
            <?php if (!empty($product['image'])): ?>
                <p style="margin-top:8px;font-size:13px;color:var(--text-muted);">Current: <?= e($product['image']) ?></p>
            <?php endif; ?>
        </div>
    </div>
    <div class="form-actions" style="margin-top:20px;">
        <button type="submit" class="btn btn-primary"><?= $product ? 'Update Product' : 'Add Product' ?></button>
        <a href="<?= url('employee/dashboard.php') ?>" class="btn btn-outline" style="margin-left:12px;">Cancel</a>
    </div>
</form>
