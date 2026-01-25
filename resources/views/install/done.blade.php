<?php
$title = 'Installation Complete';
ob_start();
?>
<h1>Installation Complete</h1>
<p>Your store is ready. The installer is now disabled.</p>
<a class="button" href="/">Go to Store</a>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/store.blade.php';
?>
