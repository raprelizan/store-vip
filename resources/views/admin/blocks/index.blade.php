<?php
use App\Services\Csrf;
$title = 'Content Blocks';
ob_start();
?>
<h1>Content Blocks</h1>
<p>Create reusable sections for the homepage, product pages, or specific content pages.</p>

<section class="card">
  <h2>Add Block</h2>
  <form method="post" action="/admin/blocks/store">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <div class="grid two-columns">
      <label>Title
        <input type="text" name="title" required>
      </label>
      <label>Target
        <select name="target_type">
          <option value="home">Homepage</option>
          <option value="product">Product Page</option>
          <option value="page">Custom Page (by slug)</option>
        </select>
      </label>
      <label>Target Slug (only for custom page)
        <input type="text" name="target_slug" placeholder="about-us">
      </label>
      <label>Position
        <select name="position">
          <option value="top">Top</option>
          <option value="bottom" selected>Bottom</option>
        </select>
      </label>
      <label>Sort Order
        <input type="number" name="sort_order" value="0">
      </label>
    </div>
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
      <div class="rich-editor" data-target="block-content" contenteditable="true" dir="auto"></div>
      <textarea name="content" id="block-content" hidden></textarea>
    </label>
    <label>
      <input type="checkbox" name="is_active" checked>
      Active
    </label>
    <button class="button" type="submit">Save Block</button>
  </form>
</section>

<section class="grid">
  <?php foreach ($blocks as $block): ?>
    <div class="card">
      <form method="post" action="/admin/blocks/update">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$block['id'] ?>">
        <div class="grid two-columns">
          <label>Title
            <input type="text" name="title" value="<?= htmlspecialchars($block['title']) ?>" required>
          </label>
          <label>Target
            <select name="target_type">
              <option value="home" <?= $block['target_type'] === 'home' ? 'selected' : '' ?>>Homepage</option>
              <option value="product" <?= $block['target_type'] === 'product' ? 'selected' : '' ?>>Product Page</option>
              <option value="page" <?= $block['target_type'] === 'page' ? 'selected' : '' ?>>Custom Page</option>
            </select>
          </label>
          <label>Target Slug
            <input type="text" name="target_slug" value="<?= htmlspecialchars($block['target_slug'] ?? '') ?>">
          </label>
          <label>Position
            <select name="position">
              <option value="top" <?= $block['position'] === 'top' ? 'selected' : '' ?>>Top</option>
              <option value="bottom" <?= $block['position'] === 'bottom' ? 'selected' : '' ?>>Bottom</option>
            </select>
          </label>
          <label>Sort Order
            <input type="number" name="sort_order" value="<?= (int)$block['sort_order'] ?>">
          </label>
        </div>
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
          <div class="rich-editor" data-target="block-content-<?= (int)$block['id'] ?>" contenteditable="true" dir="auto"><?= $block['content'] ?></div>
          <textarea name="content" id="block-content-<?= (int)$block['id'] ?>" hidden><?= htmlspecialchars($block['content']) ?></textarea>
        </label>
        <label>
          <input type="checkbox" name="is_active" <?= $block['is_active'] ? 'checked' : '' ?>>
          Active
        </label>
        <div class="table-actions">
          <button class="button" type="submit">Update</button>
        </div>
      </form>
      <form method="post" action="/admin/blocks/delete" onsubmit="return confirm('Delete this block?');">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$block['id'] ?>">
        <button class="button outline" type="submit">Delete</button>
      </form>
    </div>
  <?php endforeach; ?>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
