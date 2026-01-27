<?php
use App\Services\Csrf;
$title = 'Edit Product';
ob_start();
?>
<?php if (!$product): ?>
  <p>Product not found.</p>
<?php else: ?>
  <h1>Edit Product</h1>
  <form method="post" action="/admin/products/update" enctype="multipart/form-data">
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
      <div class="rich-toolbar">
        <button type="button" data-command="bold"><strong>B</strong></button>
        <button type="button" data-command="italic"><em>I</em></button>
        <button type="button" data-command="underline"><span>U</span></button>
        <button type="button" data-command="insertUnorderedList">• List</button>
        <button type="button" data-command="insertOrderedList">1. List</button>
        <button type="button" data-command="createLink">Link</button>
        <button type="button" data-command="insertImage">Image</button>
      </div>
      <div class="rich-editor" data-target="product-description" contenteditable="true"><?= $product['description'] ?? '' ?></div>
      <textarea name="description" id="product-description" hidden><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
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
    </label>
    <label>
      <input type="checkbox" name="is_active" <?= $product['is_active'] ? 'checked' : '' ?>>
      Active
    </label>
    <button class="button" type="submit">Update</button>
  </form>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
