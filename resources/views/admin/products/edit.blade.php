<?php
$title = 'Edit Product';
ob_start();
?>
<?php if (!$product): ?>
  <p>Product not found.</p>
<?php else: ?>
  <h1>Edit Product</h1>
  <form method="post">
    <label>Name
      <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>">
    </label>
    <label>Price
      <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($product['price']) ?>">
    </label>
    <label>Stock
      <input type="number" name="stock_quantity" value="<?= (int)$product['stock_quantity'] ?>">
    </label>
    <button class="button" type="submit">Update</button>
  </form>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
