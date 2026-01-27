<?php
use App\Services\Csrf;
$title = 'Order Details';
ob_start();
?>
<?php if (!$order): ?>
  <p>Order not found.</p>
<?php else: ?>
  <div class="card order-detail-card">
    <div class="order-detail-header">
      <div>
        <h1>Order <?= htmlspecialchars($order['order_code'] ?? (string)(int)$order['id']) ?></h1>
        <p class="muted">Placed on <?= htmlspecialchars((string)$order['created_at']) ?></p>
      </div>
      <span class="order-status-pill"><?= htmlspecialchars($order['status']) ?></span>
    </div>
    <div class="order-detail-grid">
      <div>
        <h3>Customer</h3>
        <p><?= htmlspecialchars($order['full_name']) ?></p>
        <p class="muted"><?= htmlspecialchars($order['phone']) ?></p>
      </div>
      <div>
        <h3>Product</h3>
        <p><?= htmlspecialchars($order['product_name']) ?></p>
      </div>
      <div>
        <h3>Shipping</h3>
        <p><?= htmlspecialchars($order['wilaya_name'] ?? '') ?></p>
        <p class="muted">Delivery: <?= number_format($order['delivery_price'], 2) ?> DZD</p>
      </div>
      <div>
        <h3>Total</h3>
        <p class="order-total"><?= number_format($order['total_price'], 2) ?> DZD</p>
      </div>
    </div>
  </div>
  <form method="post" action="/admin/orders/status" class="card order-detail-actions">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
    <label>Update Status
      <select name="status">
        <?php foreach (['new', 'confirmed', 'shipped', 'cancelled'] as $status): ?>
          <option value="<?= $status ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <button class="button" type="submit">Save</button>
  </form>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
