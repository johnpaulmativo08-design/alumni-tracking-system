# Alumni Tracking System

Alumni tracking for the fictional **Northbridge State University** — a demo/portfolio project.
All people, school and data are made up.

Stack: CodeIgniter 4.7 · PHP 8.2 · MariaDB (XAMPP) · CodeIgniter Shield · Tailwind CSS 4.

## Run locally

1. Start **MySQL** in the XAMPP Control Panel.
2. Copy `env` to `.env` and fill in the database settings (see the `database.default.*` keys), then:

```bash
composer install
npm install
php spark migrate --all
php spark db:seed DatabaseSeeder
npm run css:build
php spark serve --port 8080
```

Open http://localhost:8080. Use `npm run css:watch` while editing views.

## Roles

| Role | Area | Can do |
|---|---|---|
| Super Admin | /admin | Everything |
| Alumni Officer | /admin | Verification, surveys, events, announcements, job board, reports |
| Registrar | /admin | Graduate list, verification, reports |
| Dean / Program Head | /admin | Alumni list and reports for their own college |
| Alumni | /alumni | Profile, career, surveys, events, jobs |

Roles and permissions live in `app/Config/AuthGroups.php`.

## Demo accounts (local only)

Created by `app/Database/Seeds/DemoUsersSeeder.php`; the shared demo password is the
`DEMO_PASSWORD` constant in that file.

- `superadmin@northbridge.test`
- `officer@northbridge.test`
- `registrar@northbridge.test`
- `dean.ccs@northbridge.test` (College of Computing Studies)
- `maria.santos@example.test` (verified BSIT 2022 alumna)

Never use these on a public deployment.
