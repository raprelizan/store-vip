<?php
$title = 'Order Details';
ob_start();
?>
<?php if (!$order): ?>
  <p>Order not found.</p>
<?php else: ?>
  <h1>Order #<?= (int)$order['id'] ?></h1>
  <p>Product: <?= htmlspecialchars($order['product_name']) ?></p>
  <p>Customer: <?= htmlspecialchars($order['full_name']) ?></p>
  <p>Phone: <?= htmlspecialchars($order['phone']) ?></p>
  <p>Status: <?= htmlspecialchars($order['status']) ?></p>
  <p>Total: <?= number_format($order['total_price'], 2) ?> DZD</p>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
