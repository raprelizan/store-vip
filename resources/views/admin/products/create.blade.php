<?php
use App\Services\Csrf;
$title = 'Create Product';
ob_start();
?>
<h1>Create Product</h1>
<form method="post" action="/admin/products/store">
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
    <textarea name="description"></textarea>
  </label>
  <label>Original Price (optional)
    <input type="number" name="original_price" step="0.01">
  </label>
  <label>Price
    <input type="number" name="price" step="0.01">
  </label>
  <label>Stock
    <input type="number" name="stock_quantity">
  </label>
  <label>Images (one URL per line)
    <textarea name="images"></textarea>
  </label>
  <label>
    <input type="checkbox" name="is_active" checked>
    Active
  </label>
  <button class="button" type="submit">Save</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
