<?php
$title = 'Home';
ob_start();
?>
<section class="hero">
  <h1>Order Fast, Receive Faster</h1>
  <p>Explore curated products with delivery across all 58 Algerian wilayas.</p>
  <a class="button" href="/products">Shop Now</a>
</section>

<section class="section">
  <h2>Categories</h2>
  <div class="grid">
    <?php foreach ($categories as $category): ?>
      <div class="card">
        <h3><?= htmlspecialchars($category['name']) ?></h3>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section">
  <h2>Featured Products</h2>
  <div class="grid">
    <?php foreach ($products as $product): ?>
      <div class="card">
        <h3><?= htmlspecialchars($product['name']) ?></h3>
        <p><?= htmlspecialchars($product['description']) ?></p>
        <strong><?= number_format($product['price'], 2) ?> DZD</strong>
        <a class="button" href="/product?id=<?= (int)$product['id'] ?>">View</a>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
