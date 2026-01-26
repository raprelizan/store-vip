<?php
$title = 'Products';
ob_start();
?>
<h1>Products</h1>
<div class="grid">
  <?php foreach ($products as $product): ?>
    <div class="card">
      <?php if (!empty($product['image_path'])): ?>
        <img class="product-card-image" src="<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
      <?php endif; ?>
      <h3><?= htmlspecialchars($product['name']) ?></h3>
      <p><?= htmlspecialchars($product['description']) ?></p>
      <div class="price-stack">
        <?php if (!empty($product['original_price']) && $product['original_price'] > $product['price']): ?>
          <span class="price-old"><?= number_format($product['original_price'], 2) ?> DZD</span>
        <?php endif; ?>
        <span class="price-current"><?= number_format($product['price'], 2) ?> DZD</span>
      </div>
      <a class="button" href="/product?id=<?= (int)$product['id'] ?>">Order</a>
    </div>
  <?php endforeach; ?>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
