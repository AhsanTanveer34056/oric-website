# ORIC Admin Panel

Laravel 10 admin panel for the ORIC UAF website.

## Setup

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
```

## Tests

```bash
php artisan test
# 53 tests, 121 assertions (SQLite in-memory, no external services needed)
```

See the root [README](../README.md) for the full project documentation.