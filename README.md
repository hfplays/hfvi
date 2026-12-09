# HF VI — PHP 8.2+ / CodeIgniter 4 Migration

This directory (`ci4-migration/`) contains a standalone, production-structured PHP 8.2+ and CodeIgniter 4 implementation of the **HF VI** web application, migrated from Node.js + Express + EJS + SQLite while keeping the original Node.js codebase in the repository root intact.

---

## Table of Contents

1. [System Requirements](#system-requirements)
2. [Installation](#installation)
3. [Environment Configuration](#environment-configuration)
4. [SQLite Database & Existing Data Import](#sqlite-database--existing-data-import)
5. [Running Locally](#running-locally)
6. [Running Tests](#running-tests)
7. [Status Heartbeat Reporter (Cron / Systemd)](#status-heartbeat-reporter-cron--systemd)
8. [Production Deployment (Nginx / Apache)](#production-deployment-nginx--apache)
9. [Manual Runtime Verification Note](#manual-runtime-verification-note)

---

## System Requirements

- **PHP**: `8.2` or newer (`8.3` recommended)
- **Composer**: `2.x`
- **Required PHP Extensions**:
  - `intl`
  - `mbstring`
  - `json`
  - `pdo`
  - `pdo_sqlite`
  - `sqlite3`
  - `curl` (required for `hfvi:report-status`)
- **Optional PHP Extension**:
  - `redis` (`phpredis`) — enables Redis-backed comment tree caching and distributed write locking; when absent or unconfigured, the app automatically falls back to CodeIgniter file cache and `flock()` locking in `writable/cache/`.

Verify installed extensions:

```bash
php -v
php -m | grep -E 'intl|mbstring|pdo_sqlite|sqlite3|curl|redis'
```

---

## Installation

Navigate into the `ci4-migration/` directory on a host with PHP 8.2+ and Composer installed:

```bash
cd ci4-migration
composer install --no-dev --optimize-autoloader
```

For local development and running PHPUnit tests:

```bash
composer install
```

Ensure `writable/` and its subdirectories (`writable/cache`, `writable/database`, `writable/logs`, `writable/session`, `writable/uploads`) are writable by your PHP/web-server user (e.g. `www-data`).

---

## Environment Configuration

Copy `.env.example` to `.env` and fill in your credentials and keys:

```bash
cp .env.example .env
```

Generate a cryptographically random `encryption.key` (32+ bytes hex) and `SESSION_SECRET`:

```bash
php -r "echo 'encryption.key = hex2bin:' . bin2hex(random_bytes(32)) . PHP_EOL;"
php -r "echo 'SESSION_SECRET=' . bin2hex(random_bytes(32)) . PHP_EOL;"
```

Configure administrator credentials in `.env`:

- `ADMIN_USERNAME` — administrator login username or email (e.g. `contact@hfplays.com`)
- `ADMIN_PASSWORD_HASH` (recommended) **or** `ADMIN_PASSWORD` (minimum 12 characters; weak defaults are rejected):

```bash
php -r "echo 'ADMIN_PASSWORD_HASH=' . password_hash('your-strong-admin-password', PASSWORD_BCRYPT) . PHP_EOL;"
```

Other important `.env` settings:

| Variable | Purpose |
| :--- | :--- |
| `CI_ENVIRONMENT` | Set to `production` in live environments, `development` locally. |
| `app.baseURL` | Public URL with trailing slash (e.g. `https://games.hfplays.com/`). |
| `database.default.database` | SQLite file path (default: `writable/database/vi.sqlite`). |
| `CONTACT_EMAIL` | Public editorial email shown on `/contact`. |
| `SITE_URL` | Canonical URL used in `/sitemap.xml` and `/robots.txt`. |
| `APP_URL` | Origin allowed for same-origin admin mutation requests behind proxies. |
| `REDIS_URL` / `REDIS_HOST` | Optional Redis connection for comment cache & write locks. |
| `TRUST_PROXY` | Comma-separated trusted proxy IPs (`127.0.0.1,::1` by default). |

---

## SQLite Database & Existing Data Import

An exported, WAL-consolidated copy of the legacy SQLite database (`storage/vi.sqlite`) is already included at:

```text
writable/database/vi.sqlite
```

### Option A: Use the Included Migrated SQLite Database

1. Confirm `writable/database/vi.sqlite` exists and has read/write permissions for the web server user (`chmod 664 writable/database/vi.sqlite` and `chmod 775 writable/database`).
2. Mark/apply CodeIgniter schema migrations cleanly if creating a new database, or run seeding defaults cleanly:

```bash
php spark db:seed HfViSeeder
```

### Option B: Fresh Database + Import from Node.js `storage/vi.sqlite`

If you want to initialize a fresh SQLite database using CodeIgniter migrations and safely copy data from a live Node.js `storage/vi.sqlite` file (without modifying the original file):

```bash
# 1. Point .env database.default.database to your target SQLite file, then run migrations:
php spark migrate

# 2. Run idempotent defaults seeder:
php spark db:seed HfViSeeder

# 3. Safely import all records from the legacy SQLite file in read-only mode:
php spark hfvi:import-sqlite ../storage/vi.sqlite
```

The `hfvi:import-sqlite` Spark command opens the source SQLite database with `SQLITE3_OPEN_READONLY` and copies `settings`, `contact_messages`, `launchers`, `launcher_releases`, `launcher_release_assets`, `launcher_tutorials`, `launcher_videos`, `launcher_comments`, `launcher_comment_likes`, and `launcher_comment_reports` inside an atomic database transaction.

---

## Running Locally

Start the PHP built-in development server via Spark:

```bash
php spark serve --host 0.0.0.0 --port 8080
```

Then visit `http://localhost:8080/` in your browser.

---

## Running Tests

Install dev dependencies (`composer install`) and run the PHPUnit unit test suite:

```bash
composer test
# or:
./vendor/bin/phpunit
```

Tests run against an in-memory SQLite3 database configured under `Config\Database::$tests` when `CI_ENVIRONMENT=testing`.

---

## Status Heartbeat Reporter (Cron / Systemd)

In the Node.js app, `utils/status-reporter.js` ran on a `setInterval` every 300 seconds. In PHP/CodeIgniter 4, this is handled by the `php spark hfvi:report-status` CLI command so web requests stay stateless:

**Cron (every 5 minutes):**

```cron
*/5 * * * * cd /path/to/ci4-migration && php spark hfvi:report-status >/dev/null 2>&1
```

**Or Systemd worker (`--loop` mode):**

```ini
[Unit]
Description=HF VI Status Heartbeat Reporter
After=network.target

[Service]
Type=simple
WorkingDirectory=/path/to/ci4-migration
ExecStart=/usr/bin/php spark hfvi:report-status --loop
Restart=always
User=www-data

[Install]
WantedBy=multi-user.target
```

---

## Production Deployment (Nginx / Apache)

Point your web server document root strictly to `ci4-migration/public/` (never the project root, so `.env`, `app/`, and `writable/` are never exposed).

### Nginx + PHP-FPM

```nginx
server {
    listen 80;
    server_name games.hfplays.com;
    root /var/www/hf-vi/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_intercept_errors on;
    }

    location ~ /\.(?!well-known) {
        deny all;
    }
}
```

### Apache

`public/.htaccess` is included with CodeIgniter 4 rewrite rules (`mod_rewrite` enabled, `AllowOverride All` on `/var/www/hf-vi/public`).

---

## Manual Runtime Verification Note

Because this migration was authored inside a Node.js-only container without `php` or `composer` installed, live PHP execution, `composer install`, `php spark migrate`, HTTP route smoke testing under PHP-FPM, and PHPUnit test execution could not be executed in this container and should be run on the target PHP 8.2+ environment prior to DNS/traffic cutover.
