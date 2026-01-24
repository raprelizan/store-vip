<?php
$title = 'Products';
ob_start();
?>
<h1>Products</h1>
<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Price</th>
      <th>Stock</th>
      <th>Status</th>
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
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/admin.php';
?>
