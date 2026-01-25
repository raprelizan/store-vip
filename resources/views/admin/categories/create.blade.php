<?php
$title = 'Create Category';
ob_start();
?>
<h1>Create Category</h1>
<form method="post">
  <label>Name
    <input type="text" name="name">
  </label>
  <button class="button" type="submit">Save</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
