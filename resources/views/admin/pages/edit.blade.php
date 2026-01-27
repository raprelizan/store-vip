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
    <div class="rich-toolbar">
      <button type="button" data-command="bold"><strong>B</strong></button>
      <button type="button" data-command="italic"><em>I</em></button>
      <button type="button" data-command="underline"><span>U</span></button>
      <button type="button" data-command="insertUnorderedList">• List</button>
      <button type="button" data-command="insertOrderedList">1. List</button>
      <button type="button" data-command="createLink">Link</button>
      <button type="button" data-command="insertImage">Image</button>
    </div>
    <div class="rich-editor" data-target="page-content" contenteditable="true"><?= $page['content'] ?? '' ?></div>
    <textarea name="content" id="page-content" hidden><?= htmlspecialchars($page['content'] ?? '') ?></textarea>
  </label>
    <button class="button" type="submit">Update</button>
  </form>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
