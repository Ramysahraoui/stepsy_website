# Stepsy Pyjama

Online shop with cash on delivery and an admin dashboard. Plain PHP 8.1+ (small custom MVC, no framework), MySQL through PDO, Tailwind CSS and vanilla JavaScript.

## Requirements

- PHP 8.1 or newer with `pdo_mysql`, `gd` (with WebP), `fileinfo`, `mbstring`, and ideally `exif` and `intl`
- MySQL 8+ or MariaDB 10.5+
- Composer, only if you send email through SMTP
- Node, only if you change the design (the built CSS is included)

## Set up

1. Create an empty database and a user for it:

   ```sql
   CREATE DATABASE stepsy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'stepsy'@'localhost' IDENTIFIED BY 'a-strong-password';
   GRANT ALL ON stepsy.* TO 'stepsy'@'localhost';
   ```

2. Create the configuration and fill in `APP_URL` and the `DB_*` lines:

   ```bash
   cp .env.example .env
   ```

3. Install PHPMailer (skip this unless you use `MAIL_DRIVER=smtp`):

   ```bash
   composer install --no-dev --optimize-autoloader
   ```

4. Import the tables and sample content:

   ```bash
   php bin/setup.php
   ```

   Or import them yourself, for example in phpMyAdmin: `database/schema.sql` first, then `database/seed.sql`.

5. Start it locally:

   ```bash
   PHP_CLI_SERVER_WORKERS=4 php -c public/.user.ini -S localhost:8000 -t public public/index.php
   ```

   Shop: <http://localhost:8000>. Dashboard: <http://localhost:8000/admin>.

### Default admin

| Email | Password |
| --- | --- |
| `admin@stepsy.local` | `ChangeMe!2026` |

The dashboard asks for a new password at the first sign-in and stays locked until you set one. Change the email there too. If you lose the password:

```bash
php bin/setup.php --password
```

## Before you open the shop

The seed data is **sample content**. Replace it from the dashboard:

- Products, prices, fabrics, stock and pictures (the illustrations are placeholders)
- **Delivery fees**: every wilaya starts at 600 DA (Settings)
- Phone, email, Instagram, Facebook and TikTok links (Settings; empty ones stay hidden)
- Homepage banner, story and journal articles

Then check `.env`: `APP_ENV=production`, `APP_URL` starting with `https://` (this turns on secure cookies), and the email settings.

## Email alerts

The owner gets an email for each new order and contact message. Set `MAIL_TO`, then choose a driver:

| `MAIL_DRIVER` | What it does |
| --- | --- |
| `log` | Writes to `storage/logs/mail.log` (default, for testing) |
| `mail` | PHP `mail()`, common on shared hosting |
| `smtp` | PHPMailer with the `SMTP_*` settings, the most reliable |
| `none` | No email |

A mail failure never blocks an order: it is written to `storage/logs/app.log`, and the bell in the dashboard still shows it.

## Hosting

Point the web server's document root at **`/public`**. The web server user must be able to write to `public/uploads` and `storage/logs`.

**Apache:** `.htaccess` files are included; enable `mod_rewrite` and `AllowOverride All`. If your host cannot change the document root, the `.htaccess` in the project root sends everything to `/public` and keeps the other folders private.

**Nginx:** it ignores `.htaccess`, so use:

```nginx
root /var/www/stepsy/public;
index index.php;
client_max_body_size 64m;
location ~ /\.(?!well-known) { deny all; }
location /uploads/ { location ~ \.webp$ { expires 1y; } return 404; }
location / { try_files $uri /index.php?$query_string; }
location = /index.php {
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    fastcgi_pass unix:/run/php/php-fpm.sock;
}
```

Upload limits come from `public/.user.ini` (PHP-FPM and CGI). With Apache `mod_php`, set the same values in `php.ini`.

Behind a proxy or CDN, configure the web server to restore the visitor's real IP address (`mod_remoteip` or `real_ip`). Login and form limits rely on it.

## Changing the look

Colours and fonts are the tokens under `BRAND` in `resources/css/app.css`. Run `npm install` once, then:

```bash
npm run build
```

The logo is `public/assets/brand/logo.svg` (redrawn as a vector from the shop's profile picture) and the browser icon `favicon.svg`, in the same folder.

## Structure

```
public/            index.php (front controller), assets/, uploads/
app/routes.php     every URL in one place
app/Core/          Router, Controller, Database, Session, CSRF, Auth, Validator, …
app/Models/        one class per table
app/Services/      Cart, OrderService (stock and orders), ImageUploader, Mailer
app/Controllers/   storefront, AdminController, NotificationController; Admin/ for dashboard sections
app/Views/         layouts/main.php (shop), layouts/admin.php (dashboard)
database/          schema.sql, seed.sql
```

## How a few things work

- **Stock** is taken inside a locked database transaction when an order is placed, so the last piece cannot be sold twice. Cancelling an order puts it back; reopening takes it again.
- **Prices** are always read from the database. If one changes during checkout, the customer is asked to check the new total.
- **Low-stock alerts** fire when a sale brings a size down to the product's alert level, and again when it sells out.
- **The bell** asks the server for news every 30 seconds.

## Security

Prepared statements throughout, escaped output, a CSRF check on every POST in the router, hashed passwords, a new session ID at sign-in, two-hour idle sign-out, limits on login attempts, orders and messages, and a strict Content-Security-Policy. Uploads are checked by real content type and size, then re-encoded to WebP under a random name, which also removes GPS data from photos.
