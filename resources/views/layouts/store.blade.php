<?php
$settings = $GLOBALS['app_config']['settings'] ?? [];
$appName = $settings['store_name'] ?? 'Store VIP';
$footerNote = $settings['footer_note'] ?? 'Fast ordering across Algeria';
$scripts = [];
if (isset($GLOBALS['app_pdo'])) {
  try {
    $stmt = $GLOBALS['app_pdo']->query("SELECT placement, script FROM script_snippets WHERE is_active = 1");
    $scripts = $stmt ? $stmt->fetchAll() : [];
  } catch (Throwable $e) {
    $scripts = [];
  }
}
$headScripts = array_filter($scripts, fn($script) => $script['placement'] === 'head');
$bodyStartScripts = array_filter($scripts, fn($script) => $script['placement'] === 'body_start');
$bodyEndScripts = array_filter($scripts, fn($script) => $script['placement'] === 'body_end');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? $appName) ?></title>
  <meta name="description" content="<?= htmlspecialchars($description ?? ($settings['store_tagline'] ?? 'Order-based e-commerce storefront')) ?>">
  <meta property="og:title" content="<?= htmlspecialchars($title ?? $appName) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($description ?? ($settings['store_tagline'] ?? 'Order-based e-commerce storefront')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/store.css">
  <?php if (!empty($customHomeCss ?? '')): ?>
    <style><?= $customHomeCss ?></style>
  <?php endif; ?>
  <?php foreach ($headScripts as $script): ?>
    <?= $script['script'] ?>
  <?php endforeach; ?>
</head>
<body <?= $bodyAttributes ?? '' ?>>
  <?php foreach ($bodyStartScripts as $script): ?>
    <?= $script['script'] ?>
  <?php endforeach; ?>
  <header class="site-header">
    <div class="container header-inner">
      <a class="logo" href="/"><?= htmlspecialchars($appName) ?></a>
      <nav>
        <a href="/products">Products</a>
        <a href="/page?slug=about">About</a>
        <a href="/page?slug=returns">Returns</a>
      </nav>
    </div>
  </header>
  <main class="container">
    <?= $content ?? '' ?>
  </main>
  <footer class="site-footer">
    <div class="container">&copy; <?= date('Y') ?> <?= htmlspecialchars($appName) ?> · <?= htmlspecialchars($footerNote) ?></div>
  </footer>
  <?php foreach ($bodyEndScripts as $script): ?>
    <?= $script['script'] ?>
  <?php endforeach; ?>
  <?php if (!empty($customHomeJs ?? '')): ?>
    <script><?= $customHomeJs ?></script>
  <?php endif; ?>
  <script src="/assets/store.js" defer></script>
</body>
</html>
