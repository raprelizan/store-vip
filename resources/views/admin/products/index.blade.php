<?php
$title = 'Products';
ob_start();
?>
<h1>Products</h1>
<a class="button" href="/admin/products/create">Add Product</a>
<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Price</th>
      <th>Stock</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($products as $product): ?>
      <tr>
        <td><?= (int)$product['id'] ?></td>
        <td><?= htmlspecialchars($product['name']) ?></td>
        <td><?= number_format($product['price'], 2) ?> DZD</td>
        <td><?= (int)$product['stock_quantity'] ?></td>
        <td><?= $product['is_active'] ? 'Active' : 'Inactive' ?></td>
        <td><a href="/admin/products/edit?id=<?= (int)$product['id'] ?>">Edit</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
