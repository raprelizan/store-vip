<?php
$title = 'Products';
ob_start();
?>
<h1>Products</h1>
<div class="grid">
  <?php foreach ($products as $product): ?>
    <div class="card">
      <h3><?= htmlspecialchars($product['name']) ?></h3>
      <p><?= htmlspecialchars($product['description']) ?></p>
      <strong><?= number_format($product['price'], 2) ?> DZD</strong>
      <a class="button" href="/product?id=<?= (int)$product['id'] ?>">Order</a>
    </div>
  <?php endforeach; ?>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
