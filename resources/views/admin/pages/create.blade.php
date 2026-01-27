<?php
use App\Services\Csrf;
$title = 'Create Page';
ob_start();
?>
<h1>Create Page</h1>
<div class="editor-layout">
<form method="post" action="/admin/pages/store" class="editor-form">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
  <label>Title
    <input type="text" name="title">
  </label>
  <label>Slug
    <input type="text" name="slug" placeholder="about-us">
  </label>
  <label>Content
    <textarea name="content" id="page-content" class="froala-editor"></textarea>
  </label>
  <button class="button" type="submit">Save</button>
</form>
<aside class="preview-panel">
  <h2>Live Preview</h2>
  <div class="page-preview">
    <h3 data-preview-title>Page title</h3>
    <div class="product-description" data-preview-description></div>
  </div>
</aside>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
