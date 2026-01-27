<?php
$title = 'Settings';
ob_start();
?>
<h1>Store Settings</h1>
<form method="post" action="/admin/settings/update" class="card">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Services\Csrf::token()) ?>">
  <div class="grid two-columns">
    <label>Store Name
      <input type="text" name="store_name" value="<?= htmlspecialchars($settings['store_name'] ?? '') ?>">
    </label>
    <label>Store Tagline
      <input type="text" name="store_tagline" value="<?= htmlspecialchars($settings['store_tagline'] ?? '') ?>">
    </label>
    <label>Contact Phone
      <input type="text" name="contact_phone" value="<?= htmlspecialchars($settings['contact_phone'] ?? '') ?>">
    </label>
    <label>Contact Email
      <input type="email" name="contact_email" value="<?= htmlspecialchars($settings['contact_email'] ?? '') ?>">
    </label>
    <label>Contact Address
      <input type="text" name="contact_address" value="<?= htmlspecialchars($settings['contact_address'] ?? '') ?>">
    </label>
    <label>Footer Note
      <input type="text" name="footer_note" value="<?= htmlspecialchars($settings['footer_note'] ?? '') ?>">
    </label>
    <label>Order Code Prefix
      <input type="text" name="order_code_prefix" value="<?= htmlspecialchars($settings['order_code_prefix'] ?? '') ?>">
      <small>Example: TH200</small>
    </label>
    <label>Order Code Padding
      <input type="number" name="order_code_padding" min="1" max="12" value="<?= htmlspecialchars($settings['order_code_padding'] ?? '4') ?>">
      <small>How many digits to pad (e.g. 4 = 0001).</small>
    </label>
  </div>

  <h2>Homepage Content</h2>
  <div class="grid two-columns">
    <label>Hero Title
      <input type="text" name="home_hero_title" value="<?= htmlspecialchars($settings['home_hero_title'] ?? '') ?>">
    </label>
    <label>Hero Subtitle
      <input type="text" name="home_hero_subtitle" value="<?= htmlspecialchars($settings['home_hero_subtitle'] ?? '') ?>">
    </label>
    <label>Primary CTA Text
      <input type="text" name="home_primary_cta_text" value="<?= htmlspecialchars($settings['home_primary_cta_text'] ?? '') ?>">
    </label>
    <label>Primary CTA Link
      <input type="text" name="home_primary_cta_link" value="<?= htmlspecialchars($settings['home_primary_cta_link'] ?? '') ?>">
    </label>
    <label>Secondary CTA Text
      <input type="text" name="home_secondary_cta_text" value="<?= htmlspecialchars($settings['home_secondary_cta_text'] ?? '') ?>">
    </label>
    <label>Secondary CTA Link
      <input type="text" name="home_secondary_cta_link" value="<?= htmlspecialchars($settings['home_secondary_cta_link'] ?? '') ?>">
    </label>
    <label>Categories Section Title
      <input type="text" name="home_categories_title" value="<?= htmlspecialchars($settings['home_categories_title'] ?? '') ?>">
    </label>
    <label>Featured Section Title
      <input type="text" name="home_featured_title" value="<?= htmlspecialchars($settings['home_featured_title'] ?? '') ?>">
    </label>
  </div>

  <h2>Homepage Builder</h2>
  <p>Customize the homepage layout with your own HTML/CSS/JS blocks. This lets you build sections without editing code files.</p>
  <label>Custom HTML (advanced)
    <textarea name="home_custom_html" rows="8" placeholder="Paste custom HTML blocks here"><?= htmlspecialchars($settings['home_custom_html'] ?? '') ?></textarea>
  </label>
  <label>Custom CSS (advanced)
    <textarea name="home_custom_css" rows="6" placeholder="Add styles for your custom blocks"><?= htmlspecialchars($settings['home_custom_css'] ?? '') ?></textarea>
  </label>
  <label>Custom JS (advanced)
    <textarea name="home_custom_js" rows="6" placeholder="Add scripts for interactive sections"><?= htmlspecialchars($settings['home_custom_js'] ?? '') ?></textarea>
  </label>

  <h2>Admin Dashboard</h2>
  <div class="grid two-columns">
    <label>Dashboard Title
      <input type="text" name="dashboard_title" value="<?= htmlspecialchars($settings['dashboard_title'] ?? '') ?>">
    </label>
    <label>Dashboard Subtitle
      <input type="text" name="dashboard_subtitle" value="<?= htmlspecialchars($settings['dashboard_subtitle'] ?? '') ?>">
    </label>
  </div>

  <div class="form-actions">
    <button class="button" type="submit">Save Settings</button>
    <a class="button outline" href="/admin/settings/shipping">Manage Shipping</a>
  </div>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.blade.php';
?>
