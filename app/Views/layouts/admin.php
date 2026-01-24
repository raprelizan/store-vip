<?php $appName = $config['name'] ?? 'Store VIP'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Admin') ?> | <?= htmlspecialchars($appName) ?></title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
  <div class="admin-layout">
    <aside class="sidebar">
      <h2><?= htmlspecialchars($appName) ?></h2>
      <nav>
        <a href="/<?= htmlspecialchars($config['admin_path']) ?>">Dashboard</a>
        <a href="/<?= htmlspecialchars($config['admin_path']) ?>/orders">Orders</a>
        <a href="/<?= htmlspecialchars($config['admin_path']) ?>/products">Products</a>
        <a href="/<?= htmlspecialchars($config['admin_path']) ?>/logout">Logout</a>
      </nav>
    </aside>
    <section class="admin-content">
      <?= $content ?? '' ?>
    </section>
  </div>
</body>
</html>
