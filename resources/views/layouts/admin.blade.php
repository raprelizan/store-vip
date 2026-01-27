<?php
$settings = $GLOBALS['app_config']['settings'] ?? [];
$appName = $settings['store_name'] ?? 'Store VIP';
$hideSidebar = $hideSidebar ?? false;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Admin') ?> | <?= htmlspecialchars($appName) ?></title>
  <meta name="csrf-token" content="<?= htmlspecialchars(\App\Services\Csrf::token()) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/froala-editor@4.1.4/css/froala_editor.pkgd.min.css">
  <link rel="stylesheet" href="/assets/admin.css">
</head>
<body class="<?= $hideSidebar ? 'admin-auth' : '' ?>">
  <div class="admin-layout <?= $hideSidebar ? 'admin-layout--auth' : '' ?>">
    <?php if (!$hideSidebar): ?>
      <aside class="sidebar" id="admin-sidebar">
        <div class="sidebar-brand">
          <h2><?= htmlspecialchars($appName) ?></h2>
          <button class="icon-button" type="button" data-sidebar-toggle aria-label="Toggle sidebar">
            ☰
          </button>
        </div>
        <nav>
          <a href="/admin">Dashboard</a>
          <a href="/admin/orders">Orders</a>
          <a href="/admin/products">Products</a>
          <a href="/admin/categories">Categories</a>
          <a href="/admin/pages">Pages</a>
          <a href="/admin/settings">Settings</a>
          <a href="/admin/blocks">Content Blocks</a>
          <a href="/admin/scripts">Scripts</a>
          <a href="/admin/users">Users</a>
          <a href="/admin/audit">Audit Log</a>
          <a href="/admin/logout">Logout</a>
        </nav>
      </aside>
    <?php endif; ?>
    <section class="admin-content">
      <?php if (!$hideSidebar): ?>
        <header class="admin-topbar">
          <button class="icon-button mobile-only" type="button" data-sidebar-toggle aria-label="Toggle sidebar">
            ☰
          </button>
          <div class="admin-topbar-title">
            <strong><?= htmlspecialchars($title ?? 'Admin') ?></strong>
            <span><?= htmlspecialchars($settings['store_tagline'] ?? '') ?></span>
          </div>
          <div class="admin-topbar-actions">
            <a class="button outline" href="/">View Store</a>
          </div>
        </header>
      <?php endif; ?>
      <?= $content ?? '' ?>
    </section>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/froala-editor@4.1.4/js/froala_editor.pkgd.min.js"></script>
  <script src="/assets/admin.js" defer></script>
</body>
</html>
