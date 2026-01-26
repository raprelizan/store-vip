<?php
$title = 'Pages';
ob_start();
?>
<h1>Pages</h1>
<a class="button" href="/admin/pages/create">Add Page</a>
<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Title</th>
      <th>Slug</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($pages as $page): ?>
      <tr>
        <td><?= (int)$page['id'] ?></td>
        <td><?= htmlspecialchars($page['title']) ?></td>
        <td><?= htmlspecialchars($page['slug']) ?></td>
        <td class="table-actions">
          <a href="/admin/pages/edit?id=<?= (int)$page['id'] ?>">Edit</a>
          <form method="post" action="/admin/pages/delete" onsubmit="return confirm('Delete this page?');">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Services\Csrf::token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$page['id'] ?>">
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
