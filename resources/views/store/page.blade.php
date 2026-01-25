<?php
$title = $page ? $page['title'] : 'Page';
ob_start();
?>
<?php if (!$page): ?>
  <p>Page not found.</p>
<?php else: ?>
  <h1><?= htmlspecialchars($page['title']) ?></h1>
  <div class="card"><?= nl2br(htmlspecialchars($page['content'])) ?></div>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
