# Deploy on Render (web) + Aiven (MySQL)

Free setup. Render builds the `Dockerfile` from GitHub on every push; Aiven hosts MySQL.
Secrets live only in the Render dashboard — never in the repo.

## Limits of the free setup
- The Render free web service **sleeps after ~15 min idle**; the next visit takes 30–60 s to wake.
- Render's disk is **wiped on every redeploy/restart**: uploaded story images and profile photos,
  sessions and logs are lost. Database data (Aiven) is safe. To keep uploads, move them to an
  object store later (e.g. Cloudflare R2 or Backblaze B2 free tiers).
- Email reminders need SMTP settings and a scheduler (not set up).

## 1. Aiven — MySQL
1. Sign up at aiven.io → **Create service → MySQL → Free plan**, pick a region near Singapore.
2. When it is *Running*, open **Overview → Connection information** and note: Host, Port, User
   (`avnadmin`), Password, Database (`defaultdb`).
3. Click **CA certificate → Download** (`ca.pem`).

## 2. Encryption key (on your PC)
```
C:\xampp\php\php.exe spark key:generate --show
```
Copy the `hex2bin:…` value it prints. (It does not change your local .env.)

## 3. Render — web service
1. render.com → sign in with GitHub → **New → Web Service** → pick `alumni-tracking-system`
   (allow Render access to that private repo).
2. Runtime **Docker**, branch `main`, instance type **Free**.
3. **Environment variables** (Advanced → Add environment variable):

| Key | Value |
|---|---|
| `CI_ENVIRONMENT` | `production` |
| `app_baseURL` | `https://<your-service>.onrender.com/` (with the trailing slash) |
| `app_forceGlobalSecureRequests` | `true` |
| `encryption_key` | the `hex2bin:…` value from step 2 |
| `database_default_hostname` | Aiven host |
| `database_default_port` | Aiven port |
| `database_default_username` | `avnadmin` |
| `database_default_password` | Aiven password |
| `database_default_database` | `defaultdb` |
| `DB_CA_CERT` | the whole text of `ca.pem` (open it in Notepad, copy all, paste) |
| `SEED_DEMO` | `true` to load the fake Northbridge data once (only when the database is empty) |

4. **Create Web Service.** The first build takes a few minutes; on start the container runs
   migrations (and the one-time demo seed). Watch the **Logs** tab for `Migrations complete.`

If you don't know the final URL yet, create the service first, then set `app_baseURL` to the
`…onrender.com` address shown at the top and click **Save, rebuild and deploy**.

## Signing in on the live site
Test mode (one-click logins) is off in production. The demo accounts use the password in
`DemoUsersSeeder::DEMO_PASSWORD`; change them (or set `SEED_DEMO` to `false` and create real
accounts) before sharing the link widely.
