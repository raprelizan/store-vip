<?php
$title = 'Orders';
ob_start();
?>
<h1>Orders</h1>
<table>
  <thead>
    <tr>
      <th>Order Code</th>
      <th>Product</th>
      <th>Customer</th>
      <th>Phone</th>
      <th>Wilaya</th>
      <th>Delivery</th>
      <th>Status</th>
      <th>Total</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($orders as $order): ?>
      <tr>
        <td data-label="Order Code"><?= htmlspecialchars($order['order_code'] ?? (string)(int)$order['id']) ?></td>
        <td data-label="Product"><?= htmlspecialchars($order['product_name']) ?></td>
        <td data-label="Customer"><?= htmlspecialchars($order['full_name']) ?></td>
        <td data-label="Phone"><?= htmlspecialchars($order['phone']) ?></td>
        <td data-label="Wilaya"><?= htmlspecialchars($order['wilaya_name'] ?? '') ?></td>
        <td data-label="Delivery"><?= number_format($order['delivery_price'], 2) ?> DZD</td>
        <td data-label="Status"><?= htmlspecialchars($order['status']) ?></td>
        <td data-label="Total"><?= number_format($order['total_price'], 2) ?> DZD</td>
        <td data-label="Actions">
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
