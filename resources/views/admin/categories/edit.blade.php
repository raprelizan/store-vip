<?php
$title = 'Edit Category';
ob_start();
?>
<?php if (!$category): ?>
  <p>Category not found.</p>
<?php else: ?>
  <h1>Edit Category</h1>
  <form method="post">
    <label>Name
      <input type="text" name="name" value="<?= htmlspecialchars($category['name']) ?>">
    </label>
    <button class="button" type="submit">Update</button>
  </form>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
