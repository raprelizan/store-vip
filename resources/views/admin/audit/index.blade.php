<?php
$title = 'Audit Log';
ob_start();
?>
<h1>Audit Log</h1>
<ul>
  <?php foreach ($logs as $log): ?>
    <li><?= htmlspecialchars($log['action']) ?> - <?= htmlspecialchars($log['context'] ?? '') ?></li>
  <?php endforeach; ?>
</ul>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
