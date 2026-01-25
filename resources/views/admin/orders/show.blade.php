<?php
use App\Services\Csrf;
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
  <form method="post" action="/admin/orders/status">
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
