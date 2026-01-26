<?php
$title = 'Audit Log';
ob_start();
?>
<h1>Audit Log</h1>
<p>Showing the latest 10 actions. You can expand to view the full history.</p>
<div class="table-responsive">
  <table>
    <thead>
      <tr>
        <th>Time</th>
        <th>User</th>
        <th>Action</th>
        <th>Context</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($logs as $index => $log): ?>
        <tr class="<?= $index >= 10 ? 'is-hidden' : '' ?>" data-audit-row>
          <td data-label="Time"><?= htmlspecialchars($log['created_at']) ?></td>
          <td data-label="User"><?= htmlspecialchars($log['user_email'] ?? 'System') ?></td>
          <td data-label="Action"><?= htmlspecialchars($log['action']) ?></td>
          <td data-label="Context"><?= htmlspecialchars($log['context'] ?? '') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php if (count($logs) > 10): ?>
  <button class="button outline" type="button" data-audit-toggle data-label-more="Show all logs" data-label-less="Show latest 10">Show all logs</button>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
