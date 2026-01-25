<?php
$title = 'Order Success';
ob_start();
?>
<h1>Thank you!</h1>
<?php if ($order): ?>
  <p>Your order for <?= htmlspecialchars($order['product_name']) ?> has been placed.</p>
  <p>Order #<?= (int)$order['id'] ?> Total: <?= number_format($order['total_price'], 2) ?> DZD</p>
  <a class="button" href="https://wa.me/" target="_blank" rel="noopener">Contact WhatsApp</a>
<?php else: ?>
  <p>Order not found.</p>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
