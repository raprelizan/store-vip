<?php
$title = 'Dashboard';
ob_start();
?>
<h1>Dashboard</h1>
<section class="grid">
  <?php foreach ($orders as $order): ?>
    <div class="card">
      <h3><?= strtoupper(htmlspecialchars($order['status'])) ?></h3>
      <p><?= (int)$order['count'] ?> orders</p>
    </div>
  <?php endforeach; ?>
</section>

<section class="section">
  <h2>Visitors (last 7 days)</h2>
  <ul>
    <?php foreach ($visitors as $visit): ?>
      <li><?= htmlspecialchars($visit['visit_date']) ?>: <?= (int)$visit['total'] ?> visitors</li>
    <?php endforeach; ?>
  </ul>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/admin.blade.php';
?>
