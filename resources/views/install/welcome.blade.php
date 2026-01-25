<?php
$title = 'Installer';
ob_start();
?>
<h1>Store VIP Installer</h1>
<p>Welcome! This wizard will prepare the database and create your admin account.</p>
<a class="button" href="/install/requirements">Start</a>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
