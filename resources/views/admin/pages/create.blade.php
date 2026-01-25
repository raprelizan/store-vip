<?php
$title = 'Create Page';
ob_start();
?>
<h1>Create Page</h1>
<form method="post">
  <label>Title
    <input type="text" name="title">
  </label>
  <label>Content
    <textarea name="content"></textarea>
  </label>
  <button class="button" type="submit">Save</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
