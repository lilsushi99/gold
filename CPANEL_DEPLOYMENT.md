# Deploying Orisa CMS to cPanel (Truehost / Namecheap)

This guide gets a **test site** running on shared cPanel hosting in about 20-30 minutes. It was verified by simulating both
layouts below from the release zip (fresh MySQL database imported from the SQL file, production mode, real login + upload).

> **Status of the project:** the homepage, About, Services, Team, Pricing, FAQs, Contact, Portfolio (+ project pages) and the admin
> (pages, sections, media, menus, settings, users, portfolio) work. **Not built yet:** blog, working contact-form submission,
> sitemap.xml / robots.txt editor / redirects, activity-log screen. Treat this as a test deployment, not the final launch.

## 0. What you need
- cPanel hosting with **PHP 8.2 or newer** and **MySQL/MariaDB** (Truehost and Namecheap shared plans both qualify).
- The release zip: download **`orisa-cms-release.zip`** from the repository's *Releases* page
  (or build it yourself: `composer install --no-dev` then `tools/build-release.sh`).
- About 150 MB of free disk space. **No SSH is required** (it only makes a few steps easier).

## 1. Set PHP version and extensions
cPanel → **Select PHP Version** (Namecheap/Truehost) or **MultiPHP Manager** → choose **8.2** (or 8.3).
Make sure these extensions are ticked: `mbstring, xml, curl, zip, gd, pdo_mysql, mysqli, fileinfo, intl, bcmath, openssl, ctype, json, tokenizer`.
Under *Options* set `upload_max_filesize` and `post_max_size` to at least **16M** and `max_input_vars` to **3000**.

## 2. Create the database
cPanel → **MySQL® Databases**:
1. Create a database (e.g. `cpuser_orisa`), a user (e.g. `cpuser_orisa`) with a strong password, and **add the user to the database with ALL PRIVILEGES**.
2. Note the three values - cPanel adds your account prefix.

Then cPanel → **phpMyAdmin** → select the new database → **Import** → choose `orisa/database/sql/complete_database.sql`
(from the zip; extract it on your computer first) → character set **utf8mb4** → **Go**. You should see 30 tables.

## 3. Upload the application
Pick ONE layout:

### Layout A - recommended (sub-domain or domain pointing at the `public` folder)
1. File Manager → upload `orisa-cms-release.zip` to your **home directory** (`/home/cpuser/`, *not* `public_html`) → right-click → **Extract**. You now have `/home/cpuser/orisa/`.
2. cPanel → **Domains** (or *Subdomains*) → create `test.yourdomain.com` and set its **Document Root** to `orisa/public`.
   (For a main domain use *Domains → Manage → Document Root*.) This keeps `.env`, `vendor/` and the code **outside** the web root.

### Layout B - when you cannot change the document root
1. Extract the zip in your home directory so you have `/home/cpuser/orisa/`.
2. **Copy everything inside `orisa/public/`** (including the hidden `.htaccess`, and the `assets`, `cms-assets`, `uploads` folders) into `/home/cpuser/public_html/`.
3. Delete `orisa/public/`. Copy `orisa/deploy/index.public_html.php` to `public_html/index.php` (overwrite the existing `index.php`).
4. The app detects the sibling `public_html` folder automatically. If your web root has another name, edit the last lines of `orisa/bootstrap/app.php`.

## 4. Configure `.env`
In File Manager open `orisa/` → show hidden files (Settings) → copy `.env.example` to `.env` → **Edit**:

| Setting | Value |
|---|---|
| `APP_ENV` / `APP_DEBUG` | `production` / `false` |
| `APP_URL` | your exact URL, e.g. `https://test.yourdomain.com` (no trailing slash) |
| `APP_KEY` | see below |
| `DB_HOST` / `DB_PORT` | `localhost` / `3306` |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | the values from step 2 |
| `SESSION_SECURE_COOKIE` | `true` when the site uses https |
| `MAIL_*` | your SMTP details (optional for now) |

**Generating `APP_KEY`** (any one way):
- cPanel **Terminal** / SSH: `cd ~/orisa && php artisan key:generate`
- On your computer with PHP: `php -r "echo 'base64:'.base64_encode(random_bytes(32));"`
- Mac/Linux/Git-Bash: `echo "base64:$(openssl rand -base64 32)"`

Paste the result after `APP_KEY=`. Keep it secret and **never change it later** (it signs sessions and passwords resets).

## 5. Permissions
These must be writable by PHP (cPanel File Manager → Permissions → `755`, or `775` if 755 gives errors):
`orisa/storage` (and everything inside), `orisa/bootstrap/cache`, `orisa/public/uploads` (Layout B: `public_html/uploads`).
Uploaded files live in `public/uploads/` - **no `storage:link` symlink is needed**.
`public/uploads/.htaccess` blocks script execution there; do not delete it.

## 6. First visit and login
Open your URL. You should see the website. The admin is at **`/admin`**.
- Log in with the development account supplied with the project (`admin@orisa.test` + the initial password you were given).
  You will be **forced to change the password** immediately.
- Then: *Users & Roles* → create your own Super Administrator → log in as them → **delete the `admin@orisa.test` account**.
- *Website Settings* → set the logo, contact details, social links, canonical URL, Analytics IDs.

## 7. Speed: production caches (needs Terminal/SSH; optional)
```bash
cd ~/orisa
php artisan config:cache && php artisan route:cache && php artisan view:cache
```
After **any** change to `.env` run `php artisan config:cache` again (or delete `bootstrap/cache/config.php`).
Without SSH the site works fine without these caches.

## 8. HTTPS
cPanel → **SSL/TLS Status** → run **AutoSSL** for the domain. Then force https by adding this at the very top of `public/.htaccess` (Layout B: `public_html/.htaccess`):
```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [R=301,L]
```

## 9. Updating the site later
- **Code:** upload the changed files (or a new release zip extracted over the old one; keep your `.env` and `public/uploads`).
- **Database changes:** with SSH run `php artisan migrate --force`. Without SSH a new SQL patch file will be supplied.
- Then clear caches: `php artisan optimize:clear` (or delete the files in `bootstrap/cache/` except `.gitignore`/`.gitkeep`).
- **Back up** before every update: cPanel → *Backup* (home directory + MySQL) - uploads and the database are your content.

## 10. Troubleshooting
| Symptom | Fix |
|---|---|
| White page / **500** | Open `orisa/storage/logs/laravel.log` (last lines). Usual causes: wrong PHP version, missing extension, empty `APP_KEY`, wrong DB details, `storage`/`bootstrap/cache` not writable. |
| Site is unstyled / images missing | Document root is wrong (must be the folder containing `assets/` and `index.php`), or `APP_URL` is wrong. |
| Every page except `/` gives 404 | `.htaccess` missing (it is hidden - make sure it was copied) or `mod_rewrite` disabled (ask the host). |
| Uploads fail | `public/uploads` not writable; file larger than `upload_max_filesize` / `MEDIA_MAX_KB` (default 8192 KB, set in `.env`). |
| "These credentials do not match" | Password changed? Reset via *Forgot password* (needs working mail) or ask a Super Administrator to set a new one. |
| 419 "Page expired" | Session cookie issue: check `APP_URL` matches the address bar; with https set `SESSION_SECURE_COOKIE=true`. |
| Cannot reach `/admin` on Layout B | `public_html/.htaccess` and `index.php` must both be the ones from the release. |

## 11. Security checklist
- [ ] `APP_DEBUG=false`, `APP_ENV=production`.
- [ ] `.env`, `vendor/`, `storage/`, `artisan` are **not** reachable in a browser (the release check requests them and expects 403/404).
- [ ] Development admin account deleted; your own admin uses a strong password.
- [ ] HTTPS forced; `SESSION_SECURE_COOKIE=true`.
- [ ] Regular backups of the database and `public/uploads`.
- [ ] Only Super Administrators can edit custom `<head>` scripts and manage roles.

## 12. Cron jobs
None are required today. Scheduled (timed) publishing is evaluated at request time, so no cron entry is needed.
