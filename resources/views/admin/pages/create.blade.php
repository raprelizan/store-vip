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
    <textarea name="content"></textarea>
  </label>
  <button class="button" type="submit">Save</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
