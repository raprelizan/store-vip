<?php
$settings = $GLOBALS['app_config']['settings'] ?? [];
$title = $settings['home_hero_title'] ?? 'Home';
$customHomeHtml = $settings['home_custom_html'] ?? '';
$customHomeCss = $settings['home_custom_css'] ?? '';
$customHomeJs = $settings['home_custom_js'] ?? '';
$topBlocks = array_filter($blocks ?? [], fn($block) => ($block['position'] ?? 'bottom') === 'top');
$bottomBlocks = array_filter($blocks ?? [], fn($block) => ($block['position'] ?? 'bottom') === 'bottom');
ob_start();
?>
<?php foreach ($topBlocks as $block): ?>
  <section class="section">
    <?= \App\Services\HtmlSanitizer::sanitize($block['content']) ?>
  </section>
<?php endforeach; ?>
<section class="hero">
  <div class="hero-card">
    <div>
      <h1><?= htmlspecialchars($settings['home_hero_title'] ?? 'Order fast. Deliver smarter.') ?></h1>
      <p><?= htmlspecialchars($settings['home_hero_subtitle'] ?? 'Modern, lightweight storefront built for Algeria. Reliable shipping across all 58 wilayas with transparent delivery pricing.') ?></p>
    </div>
    <div class="hero-actions">
      <a class="button" href="<?= htmlspecialchars($settings['home_primary_cta_link'] ?? '/products') ?>">
        <?= htmlspecialchars($settings['home_primary_cta_text'] ?? 'Browse Products') ?>
      </a>
      <a class="button outline" href="<?= htmlspecialchars($settings['home_secondary_cta_link'] ?? '/page?slug=about') ?>">
        <?= htmlspecialchars($settings['home_secondary_cta_text'] ?? 'Learn More') ?>
      </a>
    </div>
  </div>
</section>

<section class="section">
  <h2><?= htmlspecialchars($settings['home_categories_title'] ?? 'Categories') ?></h2>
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
  <h2><?= htmlspecialchars($settings['home_featured_title'] ?? 'Featured Products') ?></h2>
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
        <a class="button" href="/product?id=<?= (int)$product['id'] ?>">View</a>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php if (trim($customHomeHtml) !== ''): ?>
  <section class="section">
    <?= \App\Services\HtmlSanitizer::sanitize($customHomeHtml) ?>
  </section>
<?php endif; ?>
<?php foreach ($bottomBlocks as $block): ?>
  <section class="section">
    <?= \App\Services\HtmlSanitizer::sanitize($block['content']) ?>
  </section>
<?php endforeach; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
