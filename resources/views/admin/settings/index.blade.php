<?php
$title = 'Settings';
ob_start();
?>
<h1>Settings</h1>
<ul>
  <?php foreach ($settings as $setting): ?>
    <li><?= htmlspecialchars($setting['setting_key']) ?>: <?= htmlspecialchars($setting['setting_value']) ?></li>
  <?php endforeach; ?>
</ul>
<a class="button" href="/admin/settings/shipping">Manage Shipping</a>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
