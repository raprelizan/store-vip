<?php
$title = 'Pages';
ob_start();
?>
<h1>Pages</h1>
<a class="button" href="/admin/pages/create">Add Page</a>
<ul>
  <?php foreach ($pages as $page): ?>
    <li><?= htmlspecialchars($page['title']) ?> <a href="/admin/pages/edit?id=<?= (int)$page['id'] ?>">Edit</a></li>
  <?php endforeach; ?>
</ul>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
