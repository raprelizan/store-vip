<?php
use App\Services\Csrf;
$title = 'Shipping';
ob_start();
?>
<h1>Wilaya Shipping</h1>
<form method="post" action="/admin/settings/shipping">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
  <table>
    <thead>
      <tr>
        <th>Wilaya</th>
        <th>Delivery Price</th>
        <th>Office Price</th>
        <th>Enabled</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($wilayas as $index => $wilaya): ?>
        <tr>
          <td>
            <?= htmlspecialchars($wilaya['name']) ?>
            <input type="hidden" name="id[]" value="<?= (int)$wilaya['id'] ?>">
          </td>
          <td><input type="number" step="0.01" name="delivery_price[]" value="<?= htmlspecialchars($wilaya['delivery_price']) ?>"></td>
          <td><input type="number" step="0.01" name="office_price[]" value="<?= htmlspecialchars($wilaya['office_price']) ?>"></td>
          <td><input type="checkbox" name="is_enabled[<?= $index ?>]" <?= $wilaya['is_enabled'] ? 'checked' : '' ?>></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <button class="button" type="submit">Save Shipping</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
