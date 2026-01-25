<?php
use App\Services\Csrf;
$title = 'Admin Account';
ob_start();
?>
<h1>Create Admin User</h1>
<form method="post" action="/install/finalize">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
  <label>App URL
    <input type="text" name="app_url" placeholder="https://your-domain.com">
  </label>
  <label>Admin Email
    <input type="email" name="admin_email" required>
  </label>
  <label>Admin Password
    <input type="password" name="admin_password" required>
  </label>
  <button class="button" type="submit">Install</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
