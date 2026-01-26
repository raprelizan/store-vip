<?php
$settings = $GLOBALS['app_config']['settings'] ?? [];
$title = $settings['dashboard_title'] ?? 'Dashboard';
ob_start();
?>
<div class="card">
  <h1><?= htmlspecialchars($settings['dashboard_title'] ?? 'Dashboard Overview') ?></h1>
  <p><?= htmlspecialchars($settings['dashboard_subtitle'] ?? 'Track orders, visitors, and store performance.') ?></p>
</div>

<section class="grid">
  <?php foreach ($orders as $order): ?>
    <div class="card metric-card">
      <small><?= strtoupper(htmlspecialchars($order['status'])) ?></small>
      <h3><?= (int)$order['count'] ?></h3>
      <span>Orders</span>
    </div>
  <?php endforeach; ?>
</section>

<?php
$visits = array_reverse($visitors);
$totals = array_map(fn($visit) => (int)$visit['total'], $visits);
$max = max($totals ?: [1]);
$points = [];
$count = max(count($totals), 1);
foreach ($totals as $index => $value) {
  $x = ($index / max($count - 1, 1)) * 100;
  $y = 100 - (($value / $max) * 100);
  $points[] = [$x, $y];
}
$linePath = '';
foreach ($points as $index => [$x, $y]) {
  $linePath .= ($index === 0 ? 'M' : ' L') . $x . ' ' . $y;
}
$fillPath = $linePath ? $linePath . ' L 100 100 L 0 100 Z' : '';
?>
<section class="card chart-card">
  <h2>Visitors (last 7 days)</h2>
  <div class="chart">
    <svg viewBox="0 0 100 100" preserveAspectRatio="none">
      <path class="chart-grid" d="M0 25 L100 25"></path>
      <path class="chart-grid" d="M0 50 L100 50"></path>
      <path class="chart-grid" d="M0 75 L100 75"></path>
      <?php if ($fillPath): ?>
        <path class="chart-fill" d="<?= $fillPath ?>"></path>
      <?php endif; ?>
      <?php if ($linePath): ?>
        <path class="chart-line" d="<?= $linePath ?>"></path>
      <?php endif; ?>
    </svg>
  </div>
  <div class="chart-labels">
    <?php foreach ($visits as $visit): ?>
      <span><?= htmlspecialchars(date('D', strtotime($visit['visit_date']))) ?></span>
    <?php endforeach; ?>
  </div>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/admin.blade.php';
?>
