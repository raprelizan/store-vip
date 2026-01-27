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
    <div class="rich-toolbar">
      <select data-command="formatSelect">
        <option value="p">Paragraph</option>
        <option value="h1">Heading 1</option>
        <option value="h2">Heading 2</option>
        <option value="h3">Heading 3</option>
      </select>
      <button type="button" data-command="bold"><strong>B</strong></button>
      <button type="button" data-command="italic"><em>I</em></button>
      <button type="button" data-command="underline"><span>U</span></button>
      <button type="button" data-command="strikeThrough">S</button>
      <button type="button" data-command="inlineCode">{ }</button>
      <button type="button" data-command="clearFormatting">Clear</button>
      <button type="button" data-command="insertUnorderedList">• List</button>
      <button type="button" data-command="insertOrderedList">1. List</button>
      <button type="button" data-command="insertHTML" data-html="<input type='checkbox' disabled> ">Checklist</button>
      <button type="button" data-command="createLink">Link</button>
      <button type="button" data-command="editLink">Edit Link</button>
      <button type="button" data-command="linkTarget">New Tab</button>
      <button type="button" data-command="unlink">Unlink</button>
      <button type="button" data-command="formatBlockquote">Quote</button>
      <button type="button" data-command="highlight">Highlight</button>
      <button type="button" data-command="alignLeft">Left</button>
      <button type="button" data-command="alignCenter">Center</button>
      <button type="button" data-command="alignRight">Right</button>
      <button type="button" data-command="alignJustify">Justify</button>
      <button type="button" data-command="insertImage">Image</button>
      <button type="button" data-command="imageLeft">Img Left</button>
      <button type="button" data-command="imageCenter">Img Center</button>
      <button type="button" data-command="imageRight">Img Right</button>
      <button type="button" data-command="imageResize">Img Size</button>
      <button type="button" data-command="removeImage">Remove Img</button>
    </div>
    <div class="rich-editor" data-target="page-content" contenteditable="true" dir="auto"><?= $page['content'] ?? '' ?></div>
    <textarea name="content" id="page-content" hidden><?= htmlspecialchars($page['content'] ?? '') ?></textarea>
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
