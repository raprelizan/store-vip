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
  <link rel="stylesheet" href="/assets/store.css">
</head>
<body <?= $bodyAttributes ?? '' ?>>
  <header class="site-header">
    <div class="container">
      <a class="logo" href="/"> <?= htmlspecialchars($appName) ?></a>
      <nav>
        <a href="/products">Products</a>
      </nav>
    </div>
  </header>
  <main class="container">
    <?= $content ?? '' ?>
  </main>
  <footer class="site-footer">
    <div class="container">&copy; <?= date('Y') ?> <?= htmlspecialchars($appName) ?></div>
  </footer>
  <script src="/assets/store.js" defer></script>
</body>
</html>
