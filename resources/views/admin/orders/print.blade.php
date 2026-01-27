<?php
$title = 'Print Order';
ob_start();
?>
<?php if (!$order): ?>
  <p>Order not found.</p>
<?php else: ?>
  <div class="card order-sheet">
    <header class="order-sheet-header">
      <div>
        <h1>Order Sheet</h1>
        <p class="muted">Order <?= htmlspecialchars($order['order_code'] ?? (string)(int)$order['id']) ?></p>
      </div>
      <div class="order-sheet-meta">
        <span class="order-status-pill"><?= htmlspecialchars($order['status']) ?></span>
        <span class="muted"><?= htmlspecialchars((string)$order['created_at']) ?></span>
      </div>
    </header>
    <div class="order-sheet-body">
      <div class="order-sheet-section">
        <h3>Customer</h3>
        <p><?= htmlspecialchars($order['full_name']) ?></p>
        <p class="muted"><?= htmlspecialchars($order['phone']) ?></p>
      </div>
      <div class="order-sheet-section">
        <h3>Product</h3>
        <p><?= htmlspecialchars($order['product_name']) ?></p>
      </div>
      <div class="order-sheet-section">
        <h3>Shipping</h3>
        <p><?= htmlspecialchars($order['wilaya_name'] ?? '') ?></p>
        <p class="muted">Delivery: <?= number_format($order['delivery_price'], 2) ?> DZD</p>
      </div>
      <div class="order-sheet-total">
        <span>Total</span>
        <strong><?= number_format($order['total_price'], 2) ?> DZD</strong>
      </div>
    </div>
  </div>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
