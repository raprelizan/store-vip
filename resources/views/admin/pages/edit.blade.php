<?php
use App\Services\Csrf;
$title = 'Edit Page';
ob_start();
?>
<?php if (!$page): ?>
  <p>Page not found.</p>
<?php else: ?>
  <h1>Edit Page</h1>
  <form method="post" action="/admin/pages/update">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <input type="hidden" name="id" value="<?= (int)$page['id'] ?>">
    <label>Title
      <input type="text" name="title" value="<?= htmlspecialchars($page['title']) ?>">
    </label>
    <label>Slug
      <input type="text" name="slug" value="<?= htmlspecialchars($page['slug']) ?>">
    </label>
    <label>Content
      <textarea name="content"><?= htmlspecialchars($page['content']) ?></textarea>
    </label>
    <button class="button" type="submit">Update</button>
  </form>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
