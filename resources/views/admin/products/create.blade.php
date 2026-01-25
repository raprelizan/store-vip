<?php
$title = 'Create Product';
ob_start();
?>
<h1>Create Product</h1>
<form method="post">
  <label>Name
    <input type="text" name="name">
  </label>
  <label>Price
    <input type="number" name="price" step="0.01">
  </label>
  <label>Stock
    <input type="number" name="stock_quantity">
  </label>
  <button class="button" type="submit">Save</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
