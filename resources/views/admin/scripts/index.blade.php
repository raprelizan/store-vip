<?php
$title = 'Scripts';
ob_start();
?>
<h1>Script Snippets</h1>
<ul>
  <?php foreach ($scripts as $script): ?>
    <li><?= htmlspecialchars($script['name']) ?> (<?= htmlspecialchars($script['placement']) ?>)</li>
  <?php endforeach; ?>
</ul>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
