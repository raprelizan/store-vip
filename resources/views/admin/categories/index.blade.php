<?php
$title = 'Categories';
ob_start();
?>
<h1>Categories</h1>
<a class="button" href="/admin/categories/create">Add Category</a>
<ul>
  <?php foreach ($categories as $category): ?>
    <li><?= htmlspecialchars($category['name']) ?> <a href="/admin/categories/edit?id=<?= (int)$category['id'] ?>">Edit</a></li>
  <?php endforeach; ?>
</ul>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
