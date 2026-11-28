# Scoot Barber

A Laravel 13 dashboard and master-data application for barbershops: daily income/expense transactions, service packages, stock items, employees, and a journal.

## Requirements

- PHP 8.3+, Composer 2
- MySQL 8 / MariaDB 10.6+
- Node.js 20+

## Setup

```sh
composer install
cp .env.example .env
php artisan key:generate
# set DB_* and ADMIN_EMAIL / ADMIN_PASSWORD in .env
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

If `ADMIN_PASSWORD` is empty, a random password is generated and printed once by the seeder.

## Roles

| Role       | Access                                                        |
| ---------- | ------------------------------------------------------------- |
| `admin`    | Everything, including packages, items, employees and journal  |
| `employee` | Dashboard and daily transactions (may edit only their own entries from today) |

Public registration is disabled; admins create employee accounts.

## Security notes

- Income totals are calculated server-side from package prices.
- All state-changing actions use POST/PUT/DELETE with CSRF protection.
- Login is rate limited (5 attempts per email + IP).
- Third-party scripts are pinned and loaded with Subresource Integrity.
