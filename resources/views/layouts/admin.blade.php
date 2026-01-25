<?php $appName = $GLOBALS['app_config']['settings']['store_name'] ?? 'Store VIP'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Admin') ?> | <?= htmlspecialchars($appName) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/admin.css">
</head>
<body>
  <div class="admin-layout">
    <aside class="sidebar">
      <h2><?= htmlspecialchars($appName) ?></h2>
      <nav>
        <a href="/admin">Dashboard</a>
        <a href="/admin/orders">Orders</a>
        <a href="/admin/products">Products</a>
        <a href="/admin/categories">Categories</a>
        <a href="/admin/pages">Pages</a>
        <a href="/admin/settings">Settings</a>
        <a href="/admin/scripts">Scripts</a>
        <a href="/admin/users">Users</a>
        <a href="/admin/audit">Audit Log</a>
        <a href="/admin/logout">Logout</a>
      </nav>
    </aside>
    <section class="admin-content">
      <?= $content ?? '' ?>
    </section>
  </div>
  <script src="/assets/admin.js" defer></script>
</body>
</html>
