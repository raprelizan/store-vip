<?php
use App\Services\Csrf;
$title = 'Create Product';
ob_start();
?>
<h1>Create Product</h1>
<div class="editor-layout">
<form method="post" action="/admin/products/store" enctype="multipart/form-data" class="editor-form">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
  <label>Category
    <select name="category_id">
      <option value="">Uncategorized</option>
      <?php foreach ($categories as $category): ?>
        <option value="<?= (int)$category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Name
    <input type="text" name="name">
  </label>
  <label>Description
    <textarea name="description" id="product-description" class="froala-editor"></textarea>
  </label>
  <?php if (!empty($hasOriginalPrice)): ?>
    <label>Original Price (optional)
      <input type="number" name="original_price" step="0.01">
    </label>
  <?php else: ?>
    <p class="muted">Original price is unavailable until the pricing migration runs.</p>
  <?php endif; ?>
  <label>Price
    <input type="number" name="price" step="0.01">
  </label>
  <label>Stock
    <input type="number" name="stock_quantity">
  </label>
  <label>Images (upload or URL)
    <small>First image is used as the main product image.</small>
    <input type="file" name="media_files[]" multiple accept="image/*">
    <textarea name="images"></textarea>
    <div class="image-list" data-image-list></div>
  </label>
  <label>
    <input type="checkbox" name="is_active" checked>
    Active
  </label>
  <button class="button" type="submit">Save</button>
</form>
<aside class="preview-panel">
  <h2>Live Preview</h2>
  <div class="product-preview">
    <div class="product-preview-media" data-preview-images></div>
    <h3 data-preview-title>Product title</h3>
    <p class="price-stack">
      <span class="price-old" data-preview-original></span>
      <span class="price-current" data-preview-price>0.00 DZD</span>
    </p>
    <div class="product-description" data-preview-description></div>
    <p data-preview-stock>Stock: 0</p>
  </div>
</aside>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
