# Stepsy Pyjama

Online women's pyjama shop in French, Arabic and English, with cash on delivery and an admin dashboard. Plain PHP 8.1+ (small custom MVC, no framework), MySQL through PDO, Tailwind CSS and vanilla JavaScript.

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

### Admin account

`php bin/setup.php` prints the admin email (`admin@stepsy.local`) and a random temporary password, once. The dashboard asks for a new password at the first sign-in and stays locked until you set one. Change the email there too.

If you imported the SQL files yourself, or lost the password, set one from a terminal:

```bash
php bin/setup.php --password
```

## Before you open the shop

The seed data is **sample content**. Replace it from the dashboard:

- Products, prices, fabrics, stock and pictures (the illustrations are placeholders)
- **Delivery fees**: every wilaya starts at 600 DA (Settings)
- Phone, email, Instagram, Facebook and TikTok links (Settings; empty ones stay hidden)
- Homepage banner, story and journal articles, in each language

Then check `.env`: `APP_ENV=production`, `APP_URL` starting with `https://` (this turns on secure cookies), and the email settings.

## Languages

Each language has its own addresses: `/fr/shop`, `/ar/shop`, `/en/shop`. An address without a language sends visitors to the one they chose before, then to their browser's, then to French. Arabic pages read right to left.

- **Products, categories, banners, articles and the homepage story:** write the main fields in French in the dashboard, and the Arabic and English ones below them. An empty translation shows the French text.
- **Colours:** names picked from the suggestions are translated automatically. The list is in `app/Lang/names.php`, with the Arabic wilaya names.
- **Buttons, messages and other fixed texts:** `app/Lang/fr.php` and `app/Lang/ar.php`. The English text is the key.

The dashboard, its alerts and the owner's emails are in French; their texts are in `app/Lang/admin.php`. Orders keep French product, colour and wilaya names whatever language the customer used.

If you installed the shop before it had languages, back up the database, then import `database/upgrade-languages.sql` once. It keeps your current texts as the English version.

## Customer accounts

Customers can create an account with a phone number and a password to see all their orders and have their address filled in at checkout. Ordering without an account still works, and those orders can be tracked with their number and phone. Phone numbers are not verified by SMS, so an account never picks up older orders by phone number alone. For a forgotten password, open **Clientes** in the dashboard and create a temporary one.

If you installed the shop before it had accounts, back up the database and import `database/upgrade-accounts.sql` once, **before** deploying the new files.

## Phone, networks and map

The bottom of every page shows the phone, the address, the social networks and a Google map, all from **Réglages**. For the map, paste the code from Google Maps (**Partager > Intégrer une carte**); only addresses on `www.google.com/maps/embed` are accepted, and the Content-Security-Policy allows frames from there alone. On a shop installed earlier, `database/upgrade-contact.sql` fills these fields where they are still empty.

## Staff

**Personnel** in the dashboard adds people who work in the shop. Each has their own email and temporary password, and only opens the areas ticked for them: orders and customers, products and stock, shop window, sales and promo codes. Settings, staff and the activity log stay with the owner, and changing someone's access asks for the owner's password. **Journal d'activité** keeps every sign-in and change for one year.

If you installed the shop before it had staff, import `database/upgrade-staff.sql` once. Until then the dashboard works as before, for the owner only.

## Sign-in code

Each person can turn on a six-digit phone code under **Compte > Code de connexion** (Google Authenticator or any app that follows RFC 6238). The owner can ask everyone for one under **Personnel**, and can turn it off for someone who lost their phone. Eight recovery codes, shown once, replace the phone. If you installed the shop before it had the code, import `database/upgrade-protection.sql` once.

If the owner loses both the phone and the recovery codes, open phpMyAdmin and run this with the right email, then sign in with the password alone:

```sql
UPDATE users SET totp_secret = '', totp_step = 0, recovery_codes = '' WHERE email = 'you@example.com';
```

## Fake orders

A phone number can have 3 orders waiting for a call, and one connection 40 waiting pieces, over the last day. Both limits are in **Réglages**; 0 turns one off. The bell warns when a limit is reached, when one connection sends 5 orders in an hour, or when 15 arrive in an hour in all. In **Commandes > En attente**, tick orders to cancel them together; their pieces go back in stock. The connection is stored as a keyed hash, not as an address. The connection limit needs `database/upgrade-protection.sql`.

## Service

**Settings > Service** in the dashboard holds the WhatsApp number, the gift wrapping price, the discreet parcel, the exchange rules and the size guide. Each one stays out of the shop until it is filled in.

- **Favourites**: kept in a cookie for guests, in the account once signed in.
- **Waiting list**: on a sold-out size a customer can leave her phone number. Putting the size back in stock rings the bell; the list has a ready WhatsApp message in her language. Her number is erased when you press “Told her”. The shop does not send messages by itself.
- **Private collection**: a switch on each collection. The photos of its pieces are replaced by satin on the server, everywhere in the shop, until the visitor asks to see them.

If you installed the shop before it had these, import `database/upgrade-service.sql` once, after `upgrade-collections.sql`. Until then the shop works as before.

## Running the shop

- **Customers** lists everyone who ordered, by phone number, with or without an account: orders, refused parcels, usual sizes and a private note.
- When a parcel comes back, set its order to **Refused**. The pieces return to stock, and the next order from that number carries a warning on the bell, in the list, on the order and in the email.
- **Sales** shows best sellers and the sizes to restock over 30 days, 90 days or 12 months.
- **Promo codes** give a percentage, an amount or free delivery, with an optional minimum, last day and number of uses. The field at checkout only appears while a code is open.
- **Delivery slips** print one A4 page per order: a label for the outside and a note for the inside. A discreet order has no shop name on its label, and a gift has no prices inside.

If you installed the shop before it had these, import `database/upgrade-dashboard.sql` once. Until then the shop works as before.

## Collections

A collection is a full-screen photo, a short story and a few chosen pieces (**Collections** in the dashboard). The first one fills the screen on the homepage and the next five are listed under it. **New collection** can start from an idea (La mariée, Le satin, L’hiver). A collection without a published product stays out of the shop.

If you installed the shop before it had collections, import `database/upgrade-collections.sql` once. Until then the shop works as before, without them. The script adds two hidden examples you can edit or delete.

## Homepage photo, gifts and outfits

- **Accueil et cadeaux** in the dashboard holds the full-screen photo under the sign, the **Offrir** page (`/gifts`, pieces in stock by budget) and the photos of the gift wrapping and the discreet parcel. Each stays out of the shop until its photo is added or its box is ticked; the two parcel photos also need their service switched on in **Réglages > Service**.
- **La tenue**, on each product, lists the pieces that go with it. Customers add each one from the same page. With a photo of the whole outfit, the page says “Voir le look” and includes the product itself. That photo is held back while one of its pieces is private and covered.
- **La matière, de près**, on each product, is a close-up of the cloth with a short text and the care advice.

If you installed the shop before it had outfits, import `database/upgrade-outfits.sql` once. Until then the shop works as before; only the outfit and the fabric block wait for it.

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

**cPanel, from Git:** clone the repository with Git Version Control into `repositories/stepsy`, then use **Pull or Deploy** > **Update from Remote** and **Deploy HEAD Commit** after each change. `.cpanel.yml` copies the shop into `~/stepsy.bouzids.com`, which must be the document root of its domain or subdomain; change `DEPLOYPATH` there to use another folder. It never touches `.env`, uploaded photos or logs. A private repository needs an SSH key without a passphrase, added to GitHub as a deploy key.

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
app/Lang/          fr.php, ar.php, admin.php (dashboard), names.php (colours, wilayas)
app/Core/          Router, Controller, Database, Session, CSRF, Auth, Validator, …
app/Models/        one class per table
app/Services/      Cart, OrderService (stock and orders), ImageUploader, Mailer
app/Controllers/   storefront, AdminController, NotificationController; Admin/ for dashboard sections
app/Views/         layouts/main.php (shop), layouts/admin.php (dashboard)
database/          schema.sql, seed.sql, upgrade-*.sql
```

## How a few things work

- **Stock** is taken inside a locked database transaction when an order is placed, so the last piece cannot be sold twice. Cancelling an order puts it back; reopening takes it again.
- **Prices** are always read from the database. If one changes during checkout, the customer is asked to check the new total.
- **Low-stock alerts** fire when a sale brings a size down to the product's alert level, and again when it sells out.
- **The bell** asks the server for news every 30 seconds.

## Security

Prepared statements throughout, escaped output, a CSRF check on every POST in the router, hashed passwords, a new session ID at sign-in, and a strict Content-Security-Policy that blocks inline scripts.

**The dashboard.** Every route under `/admin` names the area it belongs to in `app/routes.php`, and the router checks it before the controller runs. Sessions end after two idle hours, twelve hours in all, or as soon as the account is paused, removed or given a new password. Wrong passwords are counted before they are checked: 5 per account and address, 20 per address (a whole IPv6 /64 counts as one) and 10 per account from unknown devices, every 15 minutes. With the sign-in code on, a right password only leads to the code: 5 tries per address every 15 minutes and 10 per account an hour from unknown devices, and no code works twice. A sign-in on a new device and a guessing attempt both alert the owner. Weak passwords are refused.

**The shop.** Sign-ins, sign-ups, order look-ups, orders, promo codes and messages are limited too. Uploads are checked by real content type and size, then re-encoded to WebP under a random name, which also removes GPS data from photos.
