<?php
use App\Services\Csrf;
$title = 'Create Page';
ob_start();
?>
<h1>Create Page</h1>
<form method="post" action="/admin/pages/store">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
  <label>Title
    <input type="text" name="title">
  </label>
  <label>Slug
    <input type="text" name="slug" placeholder="about-us">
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
    <div class="rich-editor" data-target="page-content" contenteditable="true"></div>
    <textarea name="content" id="page-content" hidden></textarea>
  </label>
  <button class="button" type="submit">Save</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
