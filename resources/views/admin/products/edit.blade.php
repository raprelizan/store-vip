<?php
use App\Services\Csrf;
$title = 'Edit Product';
ob_start();
?>
<?php if (!$product): ?>
  <p>Product not found.</p>
<?php else: ?>
  <h1>Edit Product</h1>
  <div class="editor-layout">
  <form method="post" action="/admin/products/update" enctype="multipart/form-data" class="editor-form">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
    <label>Category
      <select name="category_id">
        <option value="">Uncategorized</option>
        <?php foreach ($categories as $category): ?>
          <option value="<?= (int)$category['id'] ?>" <?= (int)$product['category_id'] === (int)$category['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($category['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Name
      <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>">
    </label>
    <label>Description
      <textarea name="description" id="product-description" class="froala-editor"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
    </label>
    <?php if (!empty($hasOriginalPrice)): ?>
      <label>Original Price (optional)
        <input type="number" name="original_price" step="0.01" value="<?= htmlspecialchars($product['original_price'] ?? '') ?>">
      </label>
    <?php else: ?>
      <p class="muted">Original price is unavailable until the pricing migration runs.</p>
    <?php endif; ?>
    <label>Price
      <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($product['price']) ?>">
    </label>
    <label>Stock
      <input type="number" name="stock_quantity" value="<?= (int)$product['stock_quantity'] ?>">
    </label>
    <label>Images (upload or URL)
      <small>First image is used as the main product image.</small>
      <input type="file" name="media_files[]" multiple accept="image/*">
      <textarea name="images"><?php foreach ($images as $image) { echo htmlspecialchars($image['path']) . PHP_EOL; } ?></textarea>
      <div class="image-list" data-image-list></div>
    </label>
    <label>
      <input type="checkbox" name="is_active" <?= $product['is_active'] ? 'checked' : '' ?>>
      Active
    </label>
    <button class="button" type="submit">Update</button>
  </form>
  <aside class="preview-panel">
    <h2>Live Preview</h2>
    <div class="product-preview">
      <div class="product-preview-media" data-preview-images></div>
      <h3 data-preview-title><?= htmlspecialchars($product['name']) ?></h3>
      <p class="price-stack">
        <span class="price-old" data-preview-original><?= !empty($product['original_price']) ? number_format($product['original_price'], 2) . ' DZD' : '' ?></span>
        <span class="price-current" data-preview-price><?= number_format($product['price'], 2) ?> DZD</span>
      </p>
      <div class="product-description" data-preview-description><?= $product['description'] ?? '' ?></div>
      <p data-preview-stock>Stock: <?= (int)$product['stock_quantity'] ?></p>
    </div>
  </aside>
  </div>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
