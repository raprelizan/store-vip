<?php
$title = 'Shipping';
ob_start();
?>
<h1>Wilaya Shipping</h1>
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
    <?php foreach ($wilayas as $wilaya): ?>
      <tr>
        <td><?= htmlspecialchars($wilaya['name']) ?></td>
        <td><?= number_format($wilaya['delivery_price'], 2) ?> DZD</td>
        <td><?= number_format($wilaya['office_price'], 2) ?> DZD</td>
        <td><?= $wilaya['is_enabled'] ? 'Yes' : 'No' ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
