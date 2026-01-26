<?php
$title = 'Scripts';
ob_start();
?>
<h1>Script Snippets</h1>
<p>Add tracking scripts, chat widgets, or analytics tags. Choose where each script should load.</p>

<section class="card">
  <h2>Add New Script</h2>
  <form method="post" action="/admin/scripts/store">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Services\Csrf::token()) ?>">
    <label>Name
      <input type="text" name="name" required>
    </label>
    <label>Placement
      <select name="placement">
        <option value="head">Head</option>
        <option value="body_start">Body Start</option>
        <option value="body_end">Body End</option>
      </select>
    </label>
    <label>Script
      <textarea name="script" rows="6" placeholder="Paste your script snippet here" required></textarea>
    </label>
    <label>
      <input type="checkbox" name="is_active" checked>
      Active
    </label>
    <button class="button" type="submit">Save Script</button>
  </form>
</section>

<section class="grid">
  <?php foreach ($scripts as $script): ?>
    <div class="card">
      <form method="post" action="/admin/scripts/update">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Services\Csrf::token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$script['id'] ?>">
        <label>Name
          <input type="text" name="name" value="<?= htmlspecialchars($script['name']) ?>" required>
        </label>
        <label>Placement
          <select name="placement">
            <option value="head" <?= $script['placement'] === 'head' ? 'selected' : '' ?>>Head</option>
            <option value="body_start" <?= $script['placement'] === 'body_start' ? 'selected' : '' ?>>Body Start</option>
            <option value="body_end" <?= $script['placement'] === 'body_end' ? 'selected' : '' ?>>Body End</option>
          </select>
        </label>
        <label>Script
          <textarea name="script" rows="6" required><?= htmlspecialchars($script['script']) ?></textarea>
        </label>
        <label>
          <input type="checkbox" name="is_active" <?= $script['is_active'] ? 'checked' : '' ?>>
          Active
        </label>
        <div class="table-actions">
          <button class="button" type="submit">Update</button>
        </div>
      </form>
      <form method="post" action="/admin/scripts/delete" onsubmit="return confirm('Delete this script snippet?');">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Services\Csrf::token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$script['id'] ?>">
        <button class="button outline" type="submit">Delete</button>
      </form>
    </div>
  <?php endforeach; ?>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
