<?php
use App\Services\Csrf;
$title = $product ? $product['name'] : 'Product';
$bodyAttributes = $product ? 'data-base-price=\"' . htmlspecialchars((string)$product['price']) . '\"' : '';
$topBlocks = array_filter($blocks ?? [], fn($block) => ($block['position'] ?? 'bottom') === 'top');
$bottomBlocks = array_filter($blocks ?? [], fn($block) => ($block['position'] ?? 'bottom') === 'bottom');
ob_start();
?>
<?php if (!$product): ?>
  <p>Product not found.</p>
<?php else: ?>
  <?php foreach ($topBlocks as $block): ?>
    <section class="section">
      <?= \App\Services\HtmlSanitizer::sanitize($block['content']) ?>
    </section>
  <?php endforeach; ?>
  <div class="product-detail">
    <div>
      <h1><?= htmlspecialchars($product['name']) ?></h1>
      <div class="product-description"><?= \App\Services\HtmlSanitizer::sanitize($product['description']) ?></div>
      <?php if (!empty($images)): ?>
        <?php $featured = $images[0]; ?>
        <div class="product-media">
          <img class="product-hero" src="<?= htmlspecialchars($featured['path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
          <?php if (count($images) > 1): ?>
            <div class="gallery">
              <?php foreach (array_slice($images, 1) as $image): ?>
                <img src="<?= htmlspecialchars($image['path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <div class="price-stack">
        <?php if (!empty($product['original_price']) && $product['original_price'] > $product['price']): ?>
          <span class="price-old"><?= number_format($product['original_price'], 2) ?> DZD</span>
        <?php endif; ?>
        <span class="price-current"><?= number_format($product['price'], 2) ?> DZD</span>
        <?php if (!empty($product['original_price']) && $product['original_price'] > $product['price']): ?>
          <?php $discount = round((1 - ($product['price'] / $product['original_price'])) * 100); ?>
          <span class="price-badge">-<?= $discount ?>%</span>
        <?php endif; ?>
      </div>
    </div>
    <form class="order-form" method="post" action="/order">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
      <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
      <label>Full Name
        <input type="text" name="full_name" required>
      </label>
      <label>Phone Number
        <input type="tel" name="phone" pattern="^[0-9+ ]{8,15}$" required>
      </label>
      <label>Wilaya
        <select name="wilaya_id" required>
          <?php foreach ($wilayas as $wilaya): ?>
            <option value="<?= (int)$wilaya['id'] ?>" data-price="<?= htmlspecialchars($wilaya['delivery_price']) ?>">
              <?= htmlspecialchars($wilaya['name']) ?> - <?= number_format($wilaya['delivery_price'], 2) ?> DZD
            </option>
          <?php endforeach; ?>
        </select>
      </label>
      <div class="totals">
        <p>Delivery: <span id="delivery-price">0.00</span> DZD</p>
        <p>Total: <span id="total-price">0.00</span> DZD</p>
      </div>
      <button class="button" type="submit">Submit Order</button>
    </form>
  </div>
  <?php foreach ($bottomBlocks as $block): ?>
    <section class="section">
      <?= \App\Services\HtmlSanitizer::sanitize($block['content']) ?>
    </section>
  <?php endforeach; ?>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
