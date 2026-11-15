# Deploying to cheap shared hosting

Tested assumptions: a typical PHP shared host (Hostinger, Namecheap, etc.) with PHP 8.2+, MySQL/MariaDB,
SSH or a file manager, phpMyAdmin, and cron jobs. Adjust names to your host's control panel.

## 1. Prepare locally

```bash
composer install --no-dev --optimize-autoloader
npm run css:build
```

Commit nothing secret: `.env`, `vendor/`, `node_modules/`, `writable/*` contents stay out of Git.

## 2. Create the database

In the host panel: create a MySQL database and user, give the user all privileges on it.
Note the host (often `localhost`), database name, username and password.

## 3. Upload the files

The app must be served from the **`public/`** folder only. Two common layouts:

- **Best:** upload the project to `~/alumni-tracking-system/` and point the domain's document root to
  `~/alumni-tracking-system/public`.
- **If the root can't be changed** (it's fixed to `public_html`): upload the project *outside*
  `public_html`, copy the contents of `public/` into `public_html/`, then edit `public_html/index.php`
  so the paths line points at the real project:
  `require FCPATH . '../alumni-tracking-system/app/Config/Paths.php';`

Upload `vendor/` too if the host has no SSH/Composer.

Make `writable/` writable by PHP (755 folders / 644 files usually works on shared hosts).

## 4. Production `.env`

Copy `env` to `.env` on the server and set at least:

```
CI_ENVIRONMENT = production
app.baseURL = 'https://alumni.yourdomain.com/'
app.indexPage = ''
app.forceGlobalSecureRequests = true
app.appTimezone = 'Asia/Manila'

encryption.key = <run: php spark key:generate --show  — on your PC, paste the value>

database.default.hostname = localhost
database.default.database = <db name>
database.default.username = <db user>
database.default.password = <db password>
database.default.DBDriver = MySQLi
database.default.charset = utf8mb4
database.default.DBCollat = utf8mb4_unicode_ci

mail.transport = smtp
email.fromEmail = 'no-reply@yourdomain.com'
email.fromName  = 'Northbridge Alumni Office'
email.protocol  = smtp
email.SMTPHost  = smtp.hostinger.com
email.SMTPUser  = no-reply@yourdomain.com
email.SMTPPass  = <mailbox password>
email.SMTPPort  = 465
email.SMTPCrypto = ssl

# Optional: Google sign-in (redirect URI = https://alumni.yourdomain.com/auth/google/callback)
GOOGLE_CLIENT_ID =
GOOGLE_CLIENT_SECRET =
```

Never upload your local `.env`; never commit it.

## 5. Create the tables

With SSH:

```bash
cd ~/alumni-tracking-system
php spark migrate --all
php spark db:seed ReferenceSeeder      # colleges, programs, industries
```

Then create the first super admin (SSH):

```bash
php spark shield:user create -n superadmin -e you@yourdomain.com -g superadmin
```

Without SSH: run the migrations locally against an empty database, export it from phpMyAdmin
(structure + the `settings`, `colleges`, `programs`, `industries` data) and import it on the host.

**Do not run the demo seeders on a real deployment** — they create demo logins with a published
password. `demo:reset` refuses to run when `CI_ENVIRONMENT = production`.

## 6. Cron job for reminders

Daily at 8:00 AM, in the host's Cron Jobs panel:

```
/usr/bin/php /home/<user>/alumni-tracking-system/spark reminders:send --limit 150
```

The limit keeps each run under typical shared-hosting mail caps (often 100–300 per hour).

## 7. Backups

- Turn on the host's automatic daily backups if available.
- Weekly manual export from phpMyAdmin (SQL, gzip) stored off the server.
- `writable/uploads/` holds alumni photos — include it in file backups.

## 8. After going live

- Log in as super admin → **Staff accounts** to invite the officer, registrar and deans.
- Registrar → **Graduate list → Import from Excel** to load the official list.
- Open **Tracer surveys → New survey** and start from the CHED template.
- Check `https://…/login` shows the padlock (HTTPS) and that test emails arrive.
