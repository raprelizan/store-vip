<?php
$title = $page ? $page['title'] : 'Page';
$topBlocks = array_filter($blocks ?? [], fn($block) => ($block['position'] ?? 'bottom') === 'top');
$bottomBlocks = array_filter($blocks ?? [], fn($block) => ($block['position'] ?? 'bottom') === 'bottom');
ob_start();
?>
<?php if (!$page): ?>
  <p>Page not found.</p>
<?php else: ?>
  <?php foreach ($topBlocks as $block): ?>
    <section class="section">
      <?= \App\Services\HtmlSanitizer::sanitize($block['content']) ?>
    </section>
  <?php endforeach; ?>
  <h1><?= htmlspecialchars($page['title']) ?></h1>
  <div class="card"><?= \App\Services\HtmlSanitizer::sanitize($page['content']) ?></div>
  <?php foreach ($bottomBlocks as $block): ?>
    <section class="section">
      <?= \App\Services\HtmlSanitizer::sanitize($block['content']) ?>
    </section>
  <?php endforeach; ?>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
