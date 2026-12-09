# HF VI — Migration Checklist & Inventory

This checklist maps every feature, route, view, service, database table, and security control from the original Node.js (`Express + EJS + node:sqlite`) application to its CodeIgniter 4 (`PHP 8.2+`) implementation inside `ci4-migration/`.

---

## 1. HTTP Route Mapping (Express -> CodeIgniter 4)

| Express Route | CodeIgniter 4 Route (`app/Config/Routes.php`) | Controller Action | Status |
| :--- | :--- | :--- | :--- |
| `GET /index.html` | `GET index.html` | `HomeController::indexRedirect` | Migrated (301 `/`) |
| `GET /` | `GET /` | `HomeController::index` | Migrated |
| `GET /about` | `GET about` | `PageController::about` | Migrated |
| `GET /privacy-policy` | `GET privacy-policy` | `PageController::privacyPolicy` | Migrated |
| `GET /sitemap.xml` | `GET sitemap.xml` | `PageController::sitemap` | Migrated |
| `GET /robots.txt` | `GET robots.txt` | `PageController::robots` | Migrated |
| `GET /contact` | `GET contact` | `ContactController::index` | Migrated |
| `POST /contact` | `POST contact` | `ContactController::submit` | Migrated (CSRF + honeypot) |
| `GET /api/site-search` | `GET api/site-search` | `LauncherController::apiSiteSearch` | Migrated |
| `GET /search` | `GET search` | `LauncherController::search` | Migrated |
| `GET /launchers` | `GET launchers` | `LauncherController::index` | Migrated |
| `GET /tutorials` | `GET tutorials` | `LauncherController::tutorialsRedirect` | Migrated (301 `/launchers`) |
| `GET /launchers/:slug/releases/:releaseId/tutorials/:tutorialSlug` | `GET launchers/(:segment)/releases/(:num)/tutorials/(:segment)` | `LauncherController::tutorialDetail/$1/$2/$3` | Migrated |
| `GET /launchers/:slug/tutorials/:tutorialSlug` | `GET launchers/(:segment)/tutorials/(:segment)` | `LauncherController::tutorialRedirect/$1/$2` | Migrated (301) |
| `GET /launchers/:slug` | `GET launchers/(:segment)` | `LauncherController::detail/$1` | Migrated |
| `POST /launchers/:slug/comments` | `POST launchers/(:segment)/comments` | `LauncherController::postComment/$1` | Migrated (CSRF + rate limit + lock) |
| `POST /launchers/:slug/comments/:commentId/like` | `POST launchers/(:segment)/comments/(:num)/like` | `LauncherController::likeComment/$1/$2` | Migrated (CSRF header + voter cookie) |
| `POST /launchers/:slug/comments/:commentId/report` | `POST launchers/(:segment)/comments/(:num)/report` | `LauncherController::reportComment/$1/$2` | Migrated (CSRF + rate limit) |
| `GET /hf-admin` | `GET hf-admin` | `Admin\DashboardController::hfAdminRedirect` | Migrated |
| `GET /admin/login` | `GET admin/login` | `Admin\AuthController::loginForm` | Migrated |
| `POST /admin/login` | `POST admin/login` | `Admin\AuthController::login` | Migrated (JSON + HTML + CSRF) |
| `ALL /admin/logout` | `GET\|POST admin/logout` | `Admin\AuthController::logout` | Migrated |
| `GET /admin/api/session` | `GET admin/api/session` | `Admin\AuthController::sessionStatus` | Migrated |
| `GET /admin` | `GET admin` | `Admin\DashboardController::index` | Migrated (`/admin/launchers`) |
| `ALL /admin/games` | `GET admin/games` | `Admin\DashboardController::gamesRedirect` | Migrated |
| `ALL /admin/comments` | `GET admin/comments` | `Admin\DashboardController::commentsRedirect` | Migrated |
| `GET /admin/home-settings` | `GET admin/home-settings` | `Admin\SettingsController::homeSettings` | Migrated |
| `POST /admin/home-settings` | `POST admin/home-settings` | `Admin\SettingsController::saveHomeSettings` | Migrated |
| `GET /admin/ads` | `GET admin/ads` | `Admin\SettingsController::ads` | Migrated |
| `POST /admin/ads` | `POST admin/ads` | `Admin\SettingsController::saveAds` | Migrated |
| `GET /admin/messages` | `GET admin/messages` | `Admin\MessagesController::index` | Migrated |
| `POST /admin/messages/:id/delete` | `POST admin/messages/(:num)/delete` | `Admin\MessagesController::delete/$1` | Migrated |
| `POST /admin/messages/:id/toggle-read` | `POST admin/messages/(:num)/toggle-read` | `Admin\MessagesController::toggleRead/$1` | Migrated |
| `GET /admin/launcher-comments` | `GET admin/launcher-comments` | `Admin\CommentModerationController::index` | Migrated |
| `POST /admin/reports/:id/resolve` | `POST admin/reports/(:num)/resolve` | `Admin\CommentModerationController::resolveReport/$1` | Migrated |
| `POST /admin/launcher-comments/:id/reply` | `POST admin/launcher-comments/(:num)/reply` | `Admin\CommentModerationController::reply/$1` | Migrated |
| `POST /admin/launcher-comments/:id/delete` | `POST admin/launcher-comments/(:num)/delete` | `Admin\CommentModerationController::delete/$1` | Migrated |
| `GET /admin/launchers` | `GET admin/launchers` | `Admin\LauncherAdminController::index` | Migrated |
| `POST /admin/launchers/save` | `POST admin/launchers/save` | `Admin\LauncherAdminController::saveLauncher` | Migrated |
| `POST /admin/launchers/:id/delete` | `POST admin/launchers/(:num)/delete` | `Admin\LauncherAdminController::deleteLauncher/$1` | Migrated |
| `POST /admin/releases/save` | `POST admin/releases/save` | `Admin\LauncherAdminController::saveRelease` | Migrated |
| `POST /admin/releases/:id/delete` | `POST admin/releases/(:num)/delete` | `Admin\LauncherAdminController::deleteRelease/$1` | Migrated |
| `POST /admin/tutorials/save` | `POST admin/tutorials/save` | `Admin\LauncherAdminController::saveTutorial` | Migrated |
| `POST /admin/tutorials/:id/delete` | `POST admin/tutorials/(:num)/delete` | `Admin\LauncherAdminController::deleteTutorial/$1` | Migrated |
| `POST /admin/videos/save` | `POST admin/videos/save` | `Admin\LauncherAdminController::saveVideo` | Migrated |
| `POST /admin/videos/:id/save` | `POST admin/videos/(:num)/save` | `Admin\LauncherAdminController::updateVideo/$1` | Migrated |
| `POST /admin/videos/:id/delete` | `POST admin/videos/(:num)/delete` | `Admin\LauncherAdminController::deleteVideo/$1` | Migrated |
| 404 Catch-all | `$routes->set404Override(...)` | `PageController::notFound` | Migrated |

---

## 2. Backend Logic, Middleware & Utilities Mapping

| Original Node.js Module | CodeIgniter 4 Equivalent | Purpose |
| :--- | :--- | :--- |
| `config.js` | `app/Config/HfVi.php` | Typed config backed by `.env` + persistent signing key fallback |
| `database/schema.sql` | `app/Database/Migrations/*` | Schema tables (`settings`, `contact_messages`, `launchers`, etc.) |
| `database/seed.js` | `app/Database/Seeds/HfViSeeder.php` | Default ad settings + ReVIctory seed record |
| `database/db.js` | `app/Config/Database.php` + `app/Models/*.php` | SQLite3 WAL/FK/busyTimeout + 10 CI4 Models |
| `database/redis.js` | `app/Libraries/CommentCacheService.php` | Redis revisioned cache + lock with CI cache / `flock()` fallback |
| `middleware/admin-auth.js` | `AdminAuthService.php` + `AdminAuthFilter.php` + `AdminOriginFilter.php` | Cookie HMAC auth, Bearer/Basic/X-Admin-Token, origin validation |
| `middleware/security.js` | `app/Filters/SecurityHeadersFilter.php` | CSP, HSTS, X-Frame-Options, Referrer-Policy, COOP |
| `middleware/error-handler.js` | `app/Config/Exceptions.php` + `app/Views/pages/errors/*` | 404/500 safe error views |
| `utils/ad-settings.js` | `AdSettingsService.php` + `AdSettingsFilter.php` | Per-side desktop & breakpoint-based mobile ad settings injection |
| `utils/comments.js` | `app/Libraries/CommentService.php` | Reserved HF VI check, recursive depth limit, tree builder |
| `utils/dates.js` | `app/Libraries/DateFormatter.php` | SQLite UTC -> Asia/Jakarta (`UTC+7`) formatting |
| `utils/format-text.js` | `app/Libraries/TextFormatter.php` | HTML escaping + safe `**bold**` rendering |
| `utils/launcher-links.js` | `app/Libraries/LauncherLinkValidator.php` | HTTP(S)/relative URL sanitizer rejecting `javascript:`, credentials |
| `utils/launcher-catalog.js` | `app/Libraries/TutorialParserService.php` | Markdown-lite guide section/code/image parser |
| `utils/remote-image.js` | `app/Libraries/RemoteImageGuard.php` | SSRF public-IP and internal-hostname guard |
| `utils/status-reporter.js` | `StatusReporterService.php` + `Commands/ReportStatus.php` | `php spark hfvi:report-status` heartbeat reporter |
| `utils/youtube.js` | `app/Libraries/YoutubeHelper.php` | HTTPS YouTube & Shorts URL ID extractor |

---

## 3. EJS Template -> PHP View Mapping (All 23 Files)

- **Partials (`app/Views/partials/`)**:
  - `views/partials/header.ejs` -> `header.php` (adds CSRF meta tags)
  - `views/partials/footer.ejs` -> `footer.php`
  - `views/partials/admin-nav.ejs` -> `admin_nav.php`
  - `views/partials/cookies.ejs` -> `cookies.php`
  - `views/partials/search-modal.ejs` -> `search_modal.php`
  - `views/partials/info-modals.ejs` -> `info_modals.php`
  - `views/partials/page-side-ad.ejs` -> `page_side_ad.php`
  - `views/partials/launcher-comment.ejs` -> `launcher_comment.php` (adds `csrf_field()` to reply/report forms)
- **Public Pages (`app/Views/pages/`)**:
  - `views/pages/home.ejs` -> `home.php`
  - `views/pages/launchers.ejs` -> `launchers.php`
  - `views/pages/launcher-detail.ejs` -> `launcher_detail.php` (adds `csrf_field()`)
  - `views/pages/tutorial-detail.ejs` -> `tutorial_detail.php`
  - `views/pages/tutorials.ejs` -> `tutorials.php`
  - `views/pages/search.ejs` -> `search.php`
  - `views/pages/about.ejs` -> `about.php`
  - `views/pages/contact.ejs` -> `contact.php` (adds `csrf_field()`)
  - `views/pages/privacy-policy.ejs` -> `privacy_policy.php`
  - `views/pages/404.ejs` -> `errors/404.php` (plus CI4 `html/` & `cli/` error views)
- **Admin Pages (`app/Views/admin/`)**:
  - `views/admin/login.ejs` -> `login.php` (adds `csrf_field()` + `X-CSRF-TOKEN` AJAX header)
  - `views/admin/home-settings.ejs` -> `home_settings.php` (adds `csrf_field()`)
  - `views/admin/ads.ejs` -> `ads.php` (adds `csrf_field()` + `[]` multi-select checkboxes)
  - `views/admin/messages.ejs` -> `messages.php` (adds `csrf_field()`)
  - `views/admin/launcher-comments.ejs` -> `launcher_comments.php` (adds `csrf_field()`)
  - `views/admin/launchers.ejs` -> `launchers.php` (adds `csrf_field()`)
  - `views/admin/partials/launcher-project-resources.ejs` -> `partials/launcher_project_resources.php` (adds `csrf_field()`)

---

## 4. Security Controls Implemented

- **CSRF Protection**: Enabled globally via CodeIgniter `CSRF` filter (`security.csrfProtection = 'session'`, `security.regenerate = false` for multi-AJAX comment likes), with `csrf_field()` in every HTML `<form method="post">` and `X-CSRF-TOKEN` in AJAX requests (`public/js/launchers.js`, `admin/login.php`).
- **XSS Output Escaping**: All user and admin data rendered through `esc(...)` or `format_bold_text(...)` (which escapes HTML entities prior to formatting `**bold**`).
- **SQL Injection Prevention**: Every SQLite query uses bound parameters (`?` bindings or CodeIgniter Query Builder).
- **Timing-Safe Authentication & Hashing**: `hash_equals()` for plaintext/token comparisons, `password_verify()` supported via `ADMIN_PASSWORD_HASH`, HMAC-SHA256 signed cookies (`HttpOnly`, adaptive `SameSite=None; Secure` behind trusted HTTPS proxy).
- **Admin Same-Origin Check**: `AdminOriginFilter` enforces same-origin validation on all admin mutations.
- **Anti-Spam / Rate Limiting**: Honeypot fields on contact & comment forms, per-IP-hash sliding window throttling on comments (`5 / 15m`), duplicate suppression (`10s`), and reports (`10 / 1h`).
- **Static Assets**: All CSS, JS (`launchers.js` updated with CSRF header propagation), SVG, PNG, and `manifest.webmanifest` copied under `public/`.

---

## 5. Verification Status & Target Server Checks

- **Statically Verified in Container**:
  - File structure, PSR-4 namespaces/class names, `<?php` syntax tag balance, route-to-controller method signatures, view path references, zero leftover EJS syntax (`<%`), CSRF presence in all POST forms, and SQLite schema/record copy (`writable/database/vi.sqlite`) checked statically.
  - Original root Node.js project confirmed untouched.
- **Requires Execution on PHP 8.2+ Host** (PHP/Composer binaries were not installed in this container):
  1. `composer install`
  2. `php spark migrate` & `php spark db:seed HfViSeeder` (if rebuilding from scratch)
  3. `./vendor/bin/phpunit` (run all 10 unit test classes in `tests/unit/`)
  4. End-to-end HTTP walkthrough: `/`, `/launchers`, `/launchers/revictory`, comment posting/like/report, `/contact`, `/search`, `/admin/login`, and admin CRUD routes.
