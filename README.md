# ORIC UAF Website

Office of Research, Innovation & Commercialization — University of Agriculture, Faisalabad.

## Architecture

```
oric-website/
├── index.php                    # Public homepage (PHP 8.x, CSRF-protected)
├── contact.php / contact-submit.php  # Contact form with rate limiting + CSRF
├── subscribe.php                # Newsletter subscription (CSRF + rate limit)
├── unsubscribe.php              # Token-based newsletter unsubscribe
├── includes/
│   ├── db_connect.php           # PDO singleton
│   ├── functions.php            # Shared helpers
│   ├── header.php               # HTML head, CSP + cache headers
│   ├── navbar.php
│   └── footer.php
├── assets/
│   └── css/tailwind.min.css     # Built locally via npm run build
├── about-oric/                  # About, team, organogram pages
├── events/                      # workshops, seminars, conferences, announcements
├── research/                    # projects, patents, publications, centers
├── funding/                     # HEC, PSF, international, industry funding pages
├── innovation/                  # Tech transfer, commercialization, startups
├── policies/                    # Research, ethics, financial, IPR policies
├── resources/                   # Downloads, forms, useful links
├── admin/                       # Laravel 10 admin panel
└── includes/rate_limits/        # File-backed rate-limit state (auto-created, add to .gitignore)
```

### Admin panel (`admin/`)

Laravel 10 single-guard application at the `/admin` path prefix (XAMPP: `admin/public/index.php`).

```
admin/
├── app/Http/Controllers/Admin/  # One controller per resource (20+ controllers)
├── app/Http/Middleware/
│   ├── Authenticate.php         # Redirects unauthenticated users to admin.login
│   └── CheckRole.php            # Variadic role guard: role:super_admin,director
├── app/Models/                  # Eloquent models with fillable + casts
├── database/migrations/         # All schema definitions with hasColumn guards
├── database/factories/          # UserFactory (with role states), EventFactory, PublicationFactory, etc.
├── resources/views/admin/       # Blade templates
├── routes/web.php               # All admin routes with three-tier RBAC middleware
└── tests/Feature/               # PHPUnit 10 feature tests (SQLite in-memory)
```

---

## Quick Start

### Prerequisites
- PHP 8.1+
- MySQL 8 / MariaDB 10.6
- Node.js 18+ (Tailwind build)
- Composer 2

### 1 — Database

```sql
CREATE DATABASE oric_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'oric_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL ON oric_db.* TO 'oric_user'@'localhost';
```

Edit `includes/db_connect.php` with your credentials.

### 2 — Admin panel

```bash
cd admin
cp .env.example .env
# Edit .env: set DB_DATABASE, DB_USERNAME, DB_PASSWORD
# Set MAIL_HOST, MAIL_USERNAME, MAIL_PASSWORD for admin password-reset emails
# (frontend contact/newsletter emails use PHP mail() — configure XAMPP sendmail)
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed           # Creates the default super_admin account
php artisan storage:link
```

### 3 — Tailwind CSS

```bash
npm install
npm run build                 # Writes assets/css/tailwind.min.css
```

### 4 — Web server

Under XAMPP, place the project in `htdocs/oric-website/`. Access via:
- Public site: `http://localhost/oric-website/`
- Admin panel: `http://localhost/oric-website/admin/public/`

---

## User Roles

Three-tier RBAC enforced by the `CheckRole` middleware and route groups:

| Role | Access |
|------|--------|
| `content_manager` | View dashboard, contacts list, newsletter list |
| `director` | All of the above + create / edit / delete all content (events, publications, projects, patents, news, etc.) |
| `super_admin` | All of the above + manage users, view/clear activity log |

Default seeded account: `admin@uaf.edu.pk` / `Admin@1234` — **change this immediately in production**.

---

## Security Features

| Feature | Implementation |
|---------|---------------|
| CSRF protection | `hash_equals()` timing-safe token, regenerated after each POST |
| Rate limiting | File-backed rolling window (not bypassable via cookie/session reset) |
| Newsletter unsubscribe tokens | 64-hex cryptographically random (`bin2hex(random_bytes(32))`), verified with `hash_equals()` |
| Content-Security-Policy | Strict CSP headers emitted in `header.php` |
| Subresource Integrity | SRI hashes on all CDN assets (Font Awesome, AOS) |
| IP validation | `FILTER_VALIDATE_IP` before storing in DB |
| Email header injection | CRLF stripped from all `sendEmail()` fields |
| SQL injection | PDO prepared statements throughout the frontend; Eloquent in admin |
| XSS | `htmlspecialchars()` / `h()` on all output; Blade auto-escaping in admin |
| Role-based access | Three-tier `CheckRole` middleware on admin routes |
| HTTP caching | `Cache-Control: public, max-age=300` for read-only GET pages; form pages opt out with `$no_cache = true` |

---

## Running Tests

```bash
cd admin
php artisan test
```

Tests use an SQLite in-memory database. No external services needed.

**Current suite: 53 tests, 121 assertions — all passing.**

| Test file | Coverage |
|-----------|---------|
| `AuthTest.php` | Login, invalid credentials, throttle after 5, logout |
| `RbacTest.php` | Role enforcement across all three tiers (10 scenarios) |
| `ResearchProjectTest.php` | Full CRUD, required-field validation, date-order validation |
| `EventTest.php` | Full CRUD, type/status enum validation, auth guard |
| `PublicationTest.php` | Full CRUD, year range validation, status enum |
| `NewsletterTest.php` | Toggle status, delete, CSV export, role guard |

---

## Key Helper Functions (frontend `includes/functions.php`)

| Function | Description |
|----------|-------------|
| `getSetting(key, default)` | Site settings with `static $cache` (one DB hit per key per request) |
| `getEventsByType(type, limit)` | Fetch events filtered by type, ordered by date |
| `getAnnouncements(limit)` | Fetch news/announcements from DB |
| `normalizeEventRow(row)` | Normalize raw DB row to front-end field names |
| `checkRateLimit(action, ip, max, window)` | File-backed rolling window rate limiter |
| `generateCSRFToken()` | Creates + stores token in session |
| `verifyCSRFToken(token)` | Timing-safe comparison |
| `sendEmail(to, subject, body, headers)` | CRLF-safe mail wrapper |
| `setPublicCacheHeaders(maxAge)` | Emits `Cache-Control: public` headers |
| `h(string)` | `htmlspecialchars` shorthand for output escaping |
| `uploadFile(file, dir, types, maxSize)` | Validated file upload helper |
| `logActivity(action, model, id, details)` | Frontend activity logger |

---

## Performance

- `getSetting()` uses a static cache — DB hit only once per unique key per PHP request
- Dashboard consolidates all stat counts into a single `DB::selectOne()` with correlated subqueries (was 12 separate queries)
- Eager loading on paginated lists to prevent N+1 queries
- `Cache-Control: public, max-age=300` on all read-only GET pages
- Database indexes on `status`, `type`, `event_date`, `email`, and foreign-key columns

---

## License

Proprietary software developed for the University of Agriculture, Faisalabad.