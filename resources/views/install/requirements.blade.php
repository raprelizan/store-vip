<?php
$title = 'Requirements';
ob_start();
?>
<h1>Server Requirements</h1>
<ul>
  <li>PHP: <?= htmlspecialchars($requirements['php']) ?></li>
  <li>PDO MySQL: <?= $requirements['pdo'] ? 'Enabled' : 'Missing' ?></li>
  <li>mbstring: <?= $requirements['mbstring'] ? 'Enabled' : 'Missing' ?></li>
  <li>openssl: <?= $requirements['openssl'] ? 'Enabled' : 'Missing' ?></li>
</ul>
<a class="button" href="/install/database">Continue</a>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
