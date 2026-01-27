<?php
$title = 'Order Success';
ob_start();
?>
<?php if ($order): ?>
  <section class="order-success">
    <div class="order-success-card">
      <div class="order-success-header">
        <span class="order-success-icon">✓</span>
        <div>
          <h1>شكراً لك! تم تأكيد طلبك.</h1>
          <p>سنتواصل معك قريباً لتأكيد تفاصيل التوصيل.</p>
        </div>
      </div>
      <div class="order-success-grid">
        <div class="order-success-item">
          <span class="order-success-label">رقم الطلب</span>
          <strong><?= htmlspecialchars($order['order_code'] ?? (string)(int)$order['id']) ?></strong>
        </div>
        <div class="order-success-item">
          <span class="order-success-label">المنتج</span>
          <strong><?= htmlspecialchars($order['product_name']) ?></strong>
        </div>
        <div class="order-success-item">
          <span class="order-success-label">الولاية</span>
          <strong><?= htmlspecialchars($order['wilaya_name'] ?? '') ?></strong>
        </div>
        <div class="order-success-item">
          <span class="order-success-label">سعر التوصيل</span>
          <strong><?= number_format($order['delivery_price'], 2) ?> DZD</strong>
        </div>
        <div class="order-success-item order-success-total">
          <span class="order-success-label">المجموع</span>
          <strong><?= number_format($order['total_price'], 2) ?> DZD</strong>
        </div>
      </div>
      <div class="order-success-actions">
        <a class="button" href="https://wa.me/" target="_blank" rel="noopener">تواصل عبر واتساب</a>
        <a class="button outline" href="/products">تصفح المزيد</a>
      </div>
    </div>
  </section>
<?php else: ?>
  <p>Order not found.</p>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
