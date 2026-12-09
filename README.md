# HF VI

**Website:** [vi.hfplays.com](https://vi.hfplays.com)

HF VI is a launcher project catalog with documentation, release information, and community features. It provides public pages for discovering launcher projects and guides, along with an administration area for managing content and site settings.

## About

The backend is built with PHP and CodeIgniter 4. The interface uses PHP views with CSS and JavaScript assets in the public directory. Application data is stored in SQLite.

## Features

### Public site

- Launcher catalog and individual project detail pages.
- Release information, downloadable assets, videos, and tutorials.
- Launcher and tutorial search, including a JSON search endpoint.
- Threaded comments, likes, and comment reports.
- Contact form.
- Informational pages, privacy policy, sitemap, and robots.txt.

### Administration

- Admin authentication and protected sessions.
- Management of launchers, releases, assets, tutorials, and videos.
- Homepage and advertising settings.
- Contact message, comment, and report management.

## Technology

- PHP 8.2+
- CodeIgniter 4
- SQLite through PDO/SQLite3
- Composer for PHP dependencies
- PHPUnit for unit tests
- Redis is optional for caching and locking; the application provides filesystem-based fallbacks.

## Project Structure

| Directory / File | Purpose |
| --- | --- |
| `app/Config/` | Application, routing, database, security, and service configuration |
| `app/Controllers/` | Public-site and administration controllers |
| `app/Models/` | Application data access and operations |
| `app/Libraries/` | Domain services, validation, formatting, and utilities |
| `app/Filters/` | Admin authentication, origin validation, and security headers |
| `app/Database/Migrations/` | Database schema migrations |
| `app/Database/Seeds/` | Initial application data |
| `app/Views/` | Public and admin page templates |
| `public/` | Front controller and static assets |
| `tests/` | Unit tests |
| `writable/database/vi.sqlite` | Application SQLite database |
| `spark` | CodeIgniter command-line entry point |

## Data and Configuration

The core schema covers site settings, launchers, releases, assets, tutorials, videos, contact messages, comments, likes, and reports. Environment-specific settings are stored in `.env`; `.env.example` documents the available configuration variables. Credentials, encryption keys, and other secrets should be managed as environment secrets and must not be shared in repositories or public archives.

## Security

The application uses CSRF protection for forms, admin authentication and authorization, origin checks for admin mutations, output escaping, validation for links and remote images, and spam controls for comments and contact submissions.

## Credits

Made by HF Plays (Hilmi Fauzan).

## License

This project is licensed under the Apache-2.0 license.
