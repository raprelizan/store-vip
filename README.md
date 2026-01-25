# Store VIP - Order-Based E‑Commerce Platform (2026)

A lightweight, production-ready, order-only (no online payment) e‑commerce platform optimized for shared hosting (PHP 8.2+ + MySQL/MariaDB). The project ships with a **one-time installer**, modern storefront, admin panel, shipping price management for Algeria's 58 wilayas, and privacy-friendly visitor analytics.

## Features

- Modern storefront: fast, mobile-first, SEO-friendly, clean URLs
- Product listing, product pages with order form, success page
- Admin panel: dashboard, orders, products, categories, pages, settings, scripts, users, audit log
- Shipping manager: 58 wilayas + delivery pricing (office/home)
- Internal analytics + integrations (GA/GTM/Pixel ready)
- Security hardening: CSRF, rate limit, CSP, secure sessions
- Installer wizard (runs once) and then locks itself

---

## Project Structure

```
order-store/
├─ app/
│  ├─ Console/
│  │  └─ Kernel.php
│  ├─ Http/
│  │  ├─ Controllers/
│  │  │  ├─ Admin/
│  │  │  │  ├─ DashboardController.php
│  │  │  │  ├─ OrderController.php
│  │  │  │  ├─ ProductController.php
│  │  │  │  ├─ CategoryController.php
│  │  │  │  ├─ PageController.php
│  │  │  │  ├─ SettingsController.php
│  │  │  │  ├─ ScriptController.php
│  │  │  │  ├─ UserController.php
│  │  │  │  └─ AuditLogController.php
│  │  │  ├─ InstallController.php
│  │  │  ├─ StoreController.php
│  │  │  └─ AuthController.php
│  │  ├─ Middleware/
│  │  │  ├─ EnsureInstalled.php
│  │  │  ├─ BlockInstallerIfInstalled.php
│  │  │  ├─ TrackVisitors.php
│  │  │  ├─ EnsureAdmin.php
│  │  │  └─ SecurityHeaders.php
│  │  ├─ Requests/
│  │  │  ├─ OrderStoreRequest.php
│  │  │  ├─ AdminLoginRequest.php
│  │  │  ├─ ProductStoreRequest.php
│  │  │  ├─ ProductUpdateRequest.php
│  │  │  ├─ CategoryStoreRequest.php
│  │  │  ├─ PageStoreRequest.php
│  │  │  └─ SettingsUpdateRequest.php
│  │  └─ Kernel.php
│  ├─ Models/
│  │  ├─ User.php
│  │  ├─ Category.php
│  │  ├─ Product.php
│  │  ├─ ProductImage.php
│  │  ├─ Order.php
│  │  ├─ OrderItem.php
│  │  ├─ Wilaya.php
│  │  ├─ Page.php
│  │  ├─ Setting.php
│  │  ├─ ScriptSnippet.php
│  │  ├─ VisitDaily.php
│  │  ├─ AuditLog.php
│  │  └─ FailedLogin.php
│  ├─ Services/
│  │  ├─ SettingsService.php
│  │  ├─ ImageService.php
│  │  └─ AuditService.php
│  └─ Support/
│     ├─ AlgeriaWilayas.php
│     ├─ Config.php
│     ├─ Migrator.php
│     ├─ Router.php
│     └─ View.php
├─ bootstrap/
│  └─ app.php
├─ config/
│  ├─ app.php
│  ├─ database.php
│  ├─ security.php
│  └─ settings.php
├─ database/
│  ├─ migrations/
│  │  ├─ 2026_01_01_000001_create_users_table.php
│  │  ├─ 2026_01_01_000002_create_categories_table.php
│  │  ├─ 2026_01_01_000003_create_products_table.php
│  │  ├─ 2026_01_01_000004_create_product_images_table.php
│  │  ├─ 2026_01_01_000005_create_wilayas_table.php
│  │  ├─ 2026_01_01_000006_create_orders_table.php
│  │  ├─ 2026_01_01_000007_create_order_items_table.php
│  │  ├─ 2026_01_01_000008_create_pages_table.php
│  │  ├─ 2026_01_01_000009_create_settings_table.php
│  │  ├─ 2026_01_01_000010_create_script_snippets_table.php
│  │  ├─ 2026_01_01_000011_create_visit_dailies_table.php
│  │  ├─ 2026_01_01_000012_create_audit_logs_table.php
│  │  ├─ 2026_01_01_000013_create_failed_logins_table.php
│  │  └─ 2026_01_01_000014_add_indexes.php
│  ├─ seeders/
│  │  ├─ DatabaseSeeder.php
│  │  ├─ WilayaSeeder.php
│  │  ├─ CategorySeeder.php
│  │  ├─ ProductSeeder.php
│  │  ├─ PageSeeder.php
│  │  └─ SettingsSeeder.php
├─ public/
│  ├─ index.php
│  ├─ install.php
│  ├─ robots.txt
│  ├─ sitemap.xml
│  └─ assets/
│     ├─ store.css
│     ├─ admin.css
│     ├─ store.js
│     ├─ admin.js
│     └─ installer.js
├─ resources/
│  ├─ views/
│  │  ├─ layouts/
│  │  │  ├─ store.blade.php
│  │  │  └─ admin.blade.php
│  │  ├─ components/
│  │  │  ├─ flash.blade.php
│  │  │  └─ form-error.blade.php
│  │  ├─ store/
│  │  │  ├─ home.blade.php
│  │  │  ├─ products.blade.php
│  │  │  ├─ product.blade.php
│  │  │  ├─ order_success.blade.php
│  │  │  └─ page.blade.php
│  │  ├─ admin/
│  │  │  ├─ login.blade.php
│  │  │  ├─ dashboard.blade.php
│  │  │  ├─ orders/
│  │  │  │  ├─ index.blade.php
│  │  │  │  ├─ show.blade.php
│  │  │  │  └─ print.blade.php
│  │  │  ├─ products/
│  │  │  │  ├─ index.blade.php
│  │  │  │  ├─ create.blade.php
│  │  │  │  └─ edit.blade.php
│  │  │  ├─ categories/
│  │  │  │  ├─ index.blade.php
│  │  │  │  ├─ create.blade.php
│  │  │  │  └─ edit.blade.php
│  │  │  ├─ pages/
│  │  │  │  ├─ index.blade.php
│  │  │  │  ├─ create.blade.php
│  │  │  │  └─ edit.blade.php
│  │  │  ├─ settings/
│  │  │  │  ├─ index.blade.php
│  │  │  │  └─ shipping.blade.php
│  │  │  ├─ scripts/index.blade.php
│  │  │  ├─ users/index.blade.php
│  │  │  └─ audit/index.blade.php
│  │  └─ install/
│  │     ├─ welcome.blade.php
│  │     ├─ requirements.blade.php
│  │     ├─ database.blade.php
│  │     ├─ admin.blade.php
│  │     └─ done.blade.php
├─ routes/
│  ├─ web.php
│  ├─ admin.php
│  └─ install.php
├─ storage/
│  ├─ app/
│  │  └─ public/
│  │     ├─ products/
│  │     └─ logos/
│  └─ installed.lock (created after install)
├─ tests/
│  ├─ Feature/
│  │  ├─ AdminLoginTest.php
│  │  └─ OrderCreationTest.php
├─ .env.example
├─ composer.json
├─ vite.config.js
├─ package.json
├─ tailwind.config.js
├─ postcss.config.js
└─ README.md
```

---

## Installation (Shared Hosting / cPanel)

**English**
1. Upload all files to your hosting.
2. Set the document root to `/public` (or move public contents to public_html).
3. Create a MySQL database and user.
4. Visit `https://your-domain.com/install` and complete the installer.
5. After success, the installer creates `storage/installed.lock` and disables itself.
6. Recommended permissions:
   - `storage/` and `storage/logs`: **775**
   - `.env`: **640**

**Arabic (ملاحظات سريعة)**
1. ارفع الملفات بالكامل.
2. اجعل المسار العام يشير إلى مجلد `public`.
3. أنشئ قاعدة بيانات ومستخدم MySQL.
4. افتح: `https://your-domain.com/install` واتبع الخطوات.
5. بعد النجاح، سيتم إنشاء `storage/installed.lock` وتعطيل صفحة التنصيب.
6. الصلاحيات المقترحة:
   - `storage/` و `storage/logs`: **775**
   - ملف `.env`: **640**

---

## Installation (VPS)

```bash
sudo apt install nginx php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml
# Point your server root to /public
# Then open /install in the browser and finish the wizard.
```

---

## Database

- Migrations are stored in `database/migrations/`
- Seed data in `database/seeders/` (10 products, 5 categories, 58 wilayas)

---

## Security Notes

- Installer is one-time only, locked by `storage/installed.lock`
- CSRF on all POST requests
- Rate limiting for login and installer
- CSP and security headers enabled

---

## Testing

Basic feature tests are in `tests/Feature/` and can be run with:

```bash
php tests/Feature/OrderCreationTest.php
php tests/Feature/AdminLoginTest.php
```

---

## Reset Installer (Manual)

1. Delete `storage/installed.lock`
2. Remove `.env`
3. Visit `/install` and run the wizard again

> This process requires filesystem access and is intentionally manual for security.
