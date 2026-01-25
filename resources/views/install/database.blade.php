<?php
use App\Services\Csrf;
$title = 'Database';
ob_start();
?>
<h1>Database Configuration</h1>
<form method="post" action="/install/database">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
  <label>DB Host
    <input type="text" name="db_host" required>
  </label>
  <label>DB Name
    <input type="text" name="db_name" required>
  </label>
  <label>DB User
    <input type="text" name="db_user" required>
  </label>
  <label>DB Password
    <input type="password" name="db_pass">
  </label>
  <button class="button" type="submit">Continue</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
