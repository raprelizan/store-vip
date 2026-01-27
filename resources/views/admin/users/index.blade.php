<?php
use App\Services\Csrf;
$title = 'Users';
ob_start();
?>
<h1>Users</h1>
<section class="card">
  <h2>Add Admin/User</h2>
  <form method="post" action="/admin/users/store">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <label>Name
      <input type="text" name="name" required>
    </label>
    <label>Email
      <input type="email" name="email" required>
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>
    <label>Role
      <select name="role">
        <?php foreach (['admin', 'manager', 'viewer'] as $role): ?>
          <option value="<?= $role ?>"><?= ucfirst($role) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <button class="button" type="submit">Create User</button>
  </form>
</section>

<div class="table-responsive">
  <table>
    <thead>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user): ?>
        <tr>
          <td data-label="Name"><?= htmlspecialchars($user['name']) ?></td>
          <td data-label="Email"><?= htmlspecialchars($user['email']) ?></td>
          <td data-label="Role">
            <form method="post" action="/admin/users/role">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
              <select name="role">
                <?php foreach (['admin', 'manager', 'viewer'] as $role): ?>
                  <option value="<?= $role ?>" <?= $user['role'] === $role ? 'selected' : '' ?>><?= ucfirst($role) ?></option>
                <?php endforeach; ?>
              </select>
              <button class="button" type="submit">Update</button>
            </form>
          </td>
          <td data-label="Actions" class="table-actions">
            <form method="post" action="/admin/users/password">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
              <input type="password" name="password" placeholder="New password" required>
              <button class="button" type="submit">Reset Password</button>
            </form>
            <form method="post" action="/admin/users/delete" onsubmit="return confirm('Delete this user?');">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
              <button class="button outline" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
