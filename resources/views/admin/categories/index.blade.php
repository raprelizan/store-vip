<?php
$title = 'Categories';
ob_start();
?>
<h1>Categories</h1>
<a class="button" href="/admin/categories/create">Add Category</a>
<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($categories as $category): ?>
      <tr>
        <td><?= (int)$category['id'] ?></td>
        <td><?= htmlspecialchars($category['name']) ?></td>
        <td class="table-actions">
          <a href="/admin/categories/edit?id=<?= (int)$category['id'] ?>">Edit</a>
          <form method="post" action="/admin/categories/delete" onsubmit="return confirm('Delete this category?');">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Services\Csrf::token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$category['id'] ?>">
            <button class="button outline" type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
