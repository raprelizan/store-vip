<?php
$title = 'Edit Page';
ob_start();
?>
<?php if (!$page): ?>
  <p>Page not found.</p>
<?php else: ?>
  <h1>Edit Page</h1>
  <form method="post">
    <label>Title
      <input type="text" name="title" value="<?= htmlspecialchars($page['title']) ?>">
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
