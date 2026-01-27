<?php
use App\Services\Csrf;
$title = 'Edit Page';
ob_start();
?>
<?php if (!$page): ?>
  <p>Page not found.</p>
<?php else: ?>
  <h1>Edit Page</h1>
  <div class="editor-layout">
  <form method="post" action="/admin/pages/update" class="editor-form">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <input type="hidden" name="id" value="<?= (int)$page['id'] ?>">
    <label>Title
      <input type="text" name="title" value="<?= htmlspecialchars($page['title']) ?>">
    </label>
    <label>Slug
      <input type="text" name="slug" value="<?= htmlspecialchars($page['slug']) ?>">
    </label>
  <label>Content
    <textarea name="content" id="page-content" class="froala-editor"><?= htmlspecialchars($page['content'] ?? '') ?></textarea>
  </label>
    <button class="button" type="submit">Update</button>
  </form>
  <aside class="preview-panel">
    <h2>Live Preview</h2>
    <div class="page-preview">
      <h3 data-preview-title><?= htmlspecialchars($page['title']) ?></h3>
      <div class="product-description" data-preview-description><?= $page['content'] ?? '' ?></div>
    </div>
  </aside>
  </div>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
