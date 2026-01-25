<?php
$title = 'Orders';
ob_start();
?>
<h1>Orders</h1>
<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Product</th>
      <th>Customer</th>
      <th>Phone</th>
      <th>Status</th>
      <th>Total</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($orders as $order): ?>
      <tr>
        <td><?= (int)$order['id'] ?></td>
        <td><?= htmlspecialchars($order['product_name']) ?></td>
        <td><?= htmlspecialchars($order['full_name']) ?></td>
        <td><?= htmlspecialchars($order['phone']) ?></td>
        <td><?= htmlspecialchars($order['status']) ?></td>
        <td><?= number_format($order['total_price'], 2) ?> DZD</td>
        <td>
          <a href="/admin/orders/show?id=<?= (int)$order['id'] ?>">View</a>
          <a href="/admin/orders/print?id=<?= (int)$order['id'] ?>">Print</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
