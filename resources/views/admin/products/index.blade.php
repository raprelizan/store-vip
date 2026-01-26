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
      <th>Category</th>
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
        <td><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?></td>
        <td><?= htmlspecialchars($product['name']) ?></td>
        <td><?= number_format($product['price'], 2) ?> DZD</td>
        <td><?= (int)$product['stock_quantity'] ?></td>
        <td><?= $product['is_active'] ? 'Active' : 'Inactive' ?></td>
        <td class="table-actions">
          <a href="/admin/products/edit?id=<?= (int)$product['id'] ?>">Edit</a>
          <form method="post" action="/admin/products/delete" onsubmit="return confirm('Delete this product?');">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Services\Csrf::token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
            <button class="button outline" type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
