<?php $appName = $GLOBALS['app_config']['settings']['store_name'] ?? 'Store VIP'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? $appName) ?></title>
  <meta name="description" content="<?= htmlspecialchars($description ?? 'Order-based e-commerce storefront') ?>">
  <meta property="og:title" content="<?= htmlspecialchars($title ?? $appName) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($description ?? 'Order-based e-commerce storefront') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/store.css">
</head>
<body <?= $bodyAttributes ?? '' ?>>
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
    <div class="container">&copy; <?= date('Y') ?> <?= htmlspecialchars($appName) ?> · Fast ordering across Algeria</div>
  </footer>
  <script src="/assets/store.js" defer></script>
</body>
</html>
