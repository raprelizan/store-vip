<?php
$title = 'Home';
ob_start();
?>
<section class="hero">
  <div class="hero-card">
    <div>
      <h1>Order fast. Deliver smarter.</h1>
      <p>Modern, lightweight storefront built for Algeria. Reliable shipping across all 58 wilayas with transparent delivery pricing.</p>
    </div>
    <div class="hero-actions">
      <a class="button" href="/products">Browse Products</a>
      <a class="button outline" href="/page?slug=about">Learn More</a>
    </div>
  </div>
</section>

<section class="section">
  <h2>Categories</h2>
  <div class="grid">
    <?php foreach ($categories as $category): ?>
      <div class="card">
        <h3><?= htmlspecialchars($category['name']) ?></h3>
        <p>Curated selection for quick orders.</p>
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
        <div class="price-stack">
          <?php if (!empty($product['original_price']) && $product['original_price'] > $product['price']): ?>
            <span class="price-old"><?= number_format($product['original_price'], 2) ?> DZD</span>
          <?php endif; ?>
          <span class="price-current"><?= number_format($product['price'], 2) ?> DZD</span>
        </div>
        <a class="button" href="/product?id=<?= (int)$product['id'] ?>">View</a>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
