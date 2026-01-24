# Store VIP - Order-Based E‑Commerce Platform (2026)

A lightweight, production-ready, order-only (no online payment) e‑commerce platform optimized for shared hosting (PHP 8.2+ + MySQL/MariaDB). The project ships with a **one-time installer**, modern storefront, admin panel, shipping price management for Algeria's 58 wilayas, and privacy-friendly visitor analytics.

## Features

- Modern storefront: fast, mobile-first, SEO-friendly, clean URLs
- Product listing, search, filters, and product pages with order form
- Admin panel: orders inbox, products CRUD, pages manager, settings, roles
- Shipping manager: 58 wilayas + delivery pricing (office/home)
- Internal analytics + integrations (GA/GTM/Pixel)
- Security hardening: CSRF, rate limit, CSP, secure sessions
- Installer wizard (runs once) and then locks itself

---

## Project Structure

```
app/
  Controllers/
  Models/
  Services/
  Views/
config/
  app.php
  database.php
public/
  .htaccess
  index.php
  install.php
  assets/
    css/
    js/
storage/
  installed.lock (generated after install)
  logs/
  cache/
database/
  migrations/
  seeders/
    seed.php
tests/
  Feature/
    AdminLoginTest.php
    OrderCreationTest.php
.env.example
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
7. Optional cron (daily cleanup):
   ```bash
   php /path/to/project/scripts/cleanup.php
   ```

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

- SQL migrations are stored in `database/migrations/`
- Seed data in `database/seeders/seed.php` (includes 10 products, 5 categories, 58 wilayas)

---

## Security Notes

- Installer is one-time only, locked by `storage/installed.lock`
- CSRF on all POST requests
- Rate limiting for login and installer
- CSP and security headers enabled

---

## Testing

Basic feature tests are in `tests/Feature/`. These tests are lightweight and can be run with:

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
