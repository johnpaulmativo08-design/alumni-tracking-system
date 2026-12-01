# Alumni Tracking System

Alumni tracking for the fictional **Northbridge State University** (Mabalacat City, Pampanga) — a
demo/portfolio project. All people, the school and the data are made up.

**Stack:** CodeIgniter 4.7 · PHP 8.2 · MariaDB (XAMPP) · CodeIgniter Shield · Tailwind CSS 4 ·
Chart.js · PhpSpreadsheet · Dompdf · league/oauth2-google

## Features

| Area | What it does |
|---|---|
| Sign-up and roles | Alumni register with student no. + birthdate matched to the Registrar's list, accept the RA 10173 notice, then wait for verification. Staff can also create accounts from the list and email invites. Optional Google sign-in for existing accounts. Four roles: admin (Alumni Office), registrar, dean (own campus only), alumni. |
| Alumni portal | Profile and photo, career history (CHED tracer fields), further studies, licenses, surveys, events with RSVP, job board, alumni directory, "My data and privacy" (download/delete requests). Phone-friendly bottom navigation. |
| Verification | Queue with registrar comparison, approve / reject with reason / bulk approve, emails to alumni, audit log. |
| Graduate list | Excel/CSV import with preview (new / changed / errors), template, bulk invites. |
| Tracer surveys | Survey builder, CHED GTS template, batch/program targeting, results, CSV export. |
| Events and news | Events with capacity and RSVPs, attendee export; announcements with pin and scheduling. |
| Job board | Alumni post, office approves; filters by industry, type and program. |
| Reports | Employment rate per program/batch and CHED graduate employability; Excel and PDF export. |
| Admin | Staff accounts, colleges and programs, privacy requests, audit log. |

## Run locally (Windows + XAMPP)

1. Start **MySQL** in the XAMPP Control Panel.
2. Copy `env` to `.env`, fill the `database.default.*` keys, then:

```bash
composer install
npm install
php spark key:generate
php spark demo:reset --yes
npm run css:build
php spark serve --port 8080
```

Open http://localhost:8080. Run `npm run css:build` again after changing views.

Emails are written to `writable/mail/` (open them in a browser) while `mail.transport = log`.

## Demo accounts (local only)

All use the `DEMO_PASSWORD` constant in `app/Database/Seeds/DemoUsersSeeder.php`.

| Role | Email |
|---|---|
| Admin | `admin@northbridge.test` |
| Admin (second account) | `officer@northbridge.test` |
| Registrar | `registrar@northbridge.test` |
| Deans (one per campus) | `dean.ccs` (Main), `dean.bacoor`, `dean.carmona`, `dean.cavitecity`, `dean.gentrias`, `dean.imus` — all `@northbridge.test` |
| Alumni (verified, BSIT 2022) | `maria.santos@example.test` |

The ~1,300 seeded alumni accounts share the same demo password; their emails are in the
Admin → Alumni records list. **Never run the demo seeders on a public server.**

## Test mode (no checks)

For quick testing, `.env` has `app.easyAuth = true`. While it's on (development only):

- **Register** asks only for a name, program, batch, email and any password of 4+ characters. The
  account is verified and signed in right away — no student number, no Registrar match, no approval.
- **Log in** shows one-click buttons for every demo role.

Set `app.easyAuth = false` (or remove the line) to test the real sign-up rules. It never works when
`CI_ENVIRONMENT = production`.

## Useful commands

| Command | Purpose |
|---|---|
| `php spark demo:reset --yes` | Rebuild the database with fresh demo data (refuses in production) |
| `php spark reminders:send --dry-run` | Preview survey/event reminder emails (drop `--dry-run` to send) |
| `vendor/bin/phpunit` | Run the tests (uses the `alumni_tracking_test` database from `.env`) |
| `npm run css:build` | Rebuild Tailwind CSS |

## Documentation

- [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) — shared hosting setup, production `.env`, cron, backups
- `app/Config/AuthGroups.php` — roles and permissions
- `app/Libraries/ReportService.php` — how each report figure is calculated
