# YMCA Sierra Leone Members' Community

A PHP and MySQL member portal created for DCOMP207 Web Programming at Limkokwing University of Creative Technology, Sierra Leone. This is an academic project, not the official YMCA Sierra Leone website.

The portal includes member registration and login, profiles, events, learning resources, a community forum, mentorship pages and an administration area.

## Requirements

- PHP 8.1 or later with PDO MySQL and Fileinfo
- MySQL or MariaDB
- Apache (XAMPP is suitable)
- A web browser

## Local setup

1. Copy or clone the repository into the web server's document root (for XAMPP, `htdocs`). The folder may be named `ymca-sl-portal` or another name; no code requires the screenshot-timestamp folder name.
2. Start Apache and MySQL.
3. In phpMyAdmin, create/select the local `ymca_sl` database and import the root-level `database.sql`. It uses `utf8mb4` and drops existing project tables before recreating them, so use it only in a local development database.
4. Copy `config/config.sample.php` to `config/config.local.php` and set the local database connection values. Do not commit `config.local.php`.
5. Open `http://localhost/<project-folder>/` in a browser, replacing `<project-folder>` with the folder name under `htdocs`.

The sample configuration uses the common local XAMPP defaults (`root` with an empty password). Change these values if the local MySQL installation differs.
The shared asset URLs derive the project folder automatically. If needed, set `APP_BASE_PATH` in the selected config file; the older `YMCA_BASE_PATH` environment variable remains supported.

## Local demo accounts

The root `database.sql` contains local demonstration accounts, including an administrator hash. Do not use those seeded accounts on a live site. The production export contains no account records or default administrator. On production, register your own account and follow [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md) to promote it safely.

For a fresh local account, register through the site. To make that account an administrator in the local development database, run:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
```

Sign out and back in for the role change to take effect. Use only local test accounts for this academic project.

## Production setup

The shared-host SQL export is [`database/production.sql`](database/production.sql). It creates the tables and seeds five verified learning resources, but does not insert users or personal data. Import it into an already-created empty database; it does not create or select a database. The first admin is created after signup using the SQL example described in the deployment guide.

To prepare an upload package and follow the InfinityFree steps, see [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md). The package builder uses the macOS/Linux `zip` command and writes the ignored ZIP into `deploy/`.

## Seed data notes

Four sample resource records now link to verified ILO, UNICEF and WHO pages. Seven other sample resource records still use `example.org` URLs; replace them with confirmed learning materials before presenting the resource library. These changes apply to the SQL seed data, so an existing local database will need the matching resource records updated separately.

## Project structure

```text
index.php, about.php, events.php, resources.php, community.php
login.php, signup.php, dashboard.php, profile.php, mentorship.php
admin/                 Administration pages
assets/brand/          YMCA logo variants, palette, typography and icons
assets/images/         Local image placeholders for offline demos
assets/css/             Supporting application styles
config/                 PDO connection and sample configuration
includes/                Shared templates, helpers and image catalogue
docs/                    Project documentation
uploads/                 User-uploaded files (ignored by Git)
database.sql             Database schema and development seed data
```

## Brand assets

Brand SVGs are in [`assets/brand/`](assets/brand/). Use the reversed logo on dark backgrounds, the primary or stacked logo on light backgrounds, the icon mark for compact spaces, and the monochrome logo for print. Keep the SVGs' proportions and colours unchanged. The palette and type details are in [`docs/brand-guide.md`](docs/brand-guide.md).

## Image credits

Image slots and local offline fallbacks are centralized in `includes/images.php`. The site uses verified Unsplash photographs with photographer links on [`credits.php`](credits.php). Replace the local fallback artwork only when the site is expected to work offline.

## Security and local data

Passwords are hashed, database queries use PDO prepared statements, output is escaped, forms use CSRF tokens, and admin pages apply role checks. Local configuration and uploaded files are excluded from Git. Do not add credentials, `.env` files or real member uploads to commits.

The footer email addresses are `mailto:` links only. The portal does not send email or depend on `mail()`; password reset and email delivery are not implemented.

> **Info:** Free hosting does not guarantee uptime and may enforce account, traffic, storage or upload limits. Outgoing mail may not work on a free plan. This project does not rely on outgoing mail.

## Team

Team member names and roles should be added before submission.

## Live link

Not deployed yet
