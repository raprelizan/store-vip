<?php
use App\Services\Csrf;
$title = 'Admin Login';
ob_start();
?>
<div class="auth-card">
  <h1>Admin Login</h1>
  <form method="post" action="/<?= htmlspecialchars($config['admin_path']) ?>/login">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <label>Email
      <input type="email" name="email" required>
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>
    <button class="button" type="submit">Login</button>
  </form>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/admin.php';
?>
