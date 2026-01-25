<?php
use App\Services\Csrf;
$title = $product ? $product['name'] : 'Product';
ob_start();
?>
<?php if (!$product): ?>
  <p>Product not found.</p>
<?php else: ?>
  <div class="product-detail">
    <div>
      <h1><?= htmlspecialchars($product['name']) ?></h1>
      <p><?= htmlspecialchars($product['description']) ?></p>
      <strong><?= number_format($product['price'], 2) ?> DZD</strong>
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
  <script>
    const select = document.querySelector('select[name="wilaya_id"]');
    const delivery = document.getElementById('delivery-price');
    const total = document.getElementById('total-price');
    const basePrice = <?= json_encode((float)$product['price']) ?>;
    function updatePrice() {
      const price = parseFloat(select.options[select.selectedIndex].dataset.price || 0);
      delivery.textContent = price.toFixed(2);
      total.textContent = (basePrice + price).toFixed(2);
    }
    select.addEventListener('change', updatePrice);
    updatePrice();
  </script>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.php';
?>
