<div align="center">

<img src="docs/screenshots/banner.png" alt="Scoot Barber" width="100%">

### A dashboard and bookkeeping app for barbershops

Record every haircut and every purchase, see today's income and this month's cash at a glance,<br>
and manage service packages, stock and staff, with separate access for the owner and the barbers.

![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL_8%20%2F%20MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/SB_Admin_2_·_Bootstrap_5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-FF6384?style=flat-square&logo=chartdotjs&logoColor=white)
![DataTables](https://img.shields.io/badge/DataTables-1F6FEB?style=flat-square)

</div>

---

## 📸 Screenshots

<img src="docs/screenshots/dashboard.png" alt="Dashboard with income chart and best-selling packages" width="100%">

<img src="docs/screenshots/transactions.png" alt="Daily transactions and journal" width="100%">

<img src="docs/screenshots/master-data.png" alt="Service packages, stock items and employees" width="100%">

<img src="docs/screenshots/login.png" alt="Login page" width="100%">

<sub>Screenshots use demo data based on the database seeders.</sub>

## ✨ Features

| Page | What it does |
| --- | --- |
| 📊 **Dashboard** | Today's income and expenses, this month's cash (green or red), an income-per-day line chart and a best-selling-packages doughnut chart |
| 💈 **Daily transactions** | Record income (a service package × quantity) and expenses (a stock item + amount). Totals for income are calculated on the server from package prices |
| 📒 **Journal** | Every transaction with a date-range filter and CSV, Excel, PDF and print export |
| ✂️ **Service packages** | Haircut for men or kids, shaving, hair wash, colouring and so on, with prices |
| 🧴 **Stock items** | Scissors, clippers, razors, towels and more, with stock counts |
| 👥 **Employees** | Admins create barber accounts (public registration is disabled) |

## 👮 Roles

| Role | Access |
| --- | --- |
| `admin` | Everything, including packages, items, employees and the journal |
| `employee` | Dashboard and daily transactions (may edit only their own entries from today) |

```mermaid
flowchart LR
    E([Barber]) --> D[Dashboard]
    E --> T[Daily transactions]
    A([Owner / admin]) --> D
    A --> T
    A --> J[Journal + export]
    A --> P[Packages]
    A --> I[Stock items]
    A --> M[Employees]
```

## 🚀 Getting started

Requirements: PHP 8.3+ and Composer 2, MySQL 8 or MariaDB 10.6+, Node.js 20+.

```sh
composer install
cp .env.example .env
php artisan key:generate
# set DB_* and ADMIN_EMAIL / ADMIN_PASSWORD in .env
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

If `ADMIN_PASSWORD` is empty, a random password is generated and printed once by the seeder. The seeders also add sample packages, stock items and transactions.

## 🔒 Security notes

- Income totals are calculated server-side from package prices.
- All state-changing actions use POST, PUT or DELETE with CSRF protection.
- Login is rate limited (5 attempts per email + IP).
- Third-party scripts are pinned and loaded with Subresource Integrity.
- Item and package names never land inside inline JavaScript strings: option lists come from `<template>` elements and chart data from `@json`, so a crafted name cannot run script in an employee's browser.
- Employees can only edit or delete their own transactions from today; admin pages return `403` for them.
- Tests in `tests/Feature` cover these rules. CI runs them plus `composer audit` and `npm audit`.

## 📁 Project structure

```
app/Http/Controllers         Dashboard, Transaction, Journal, Package, Item, Employee
app/Http/Middleware          RoleCheck (role:admin)
app/Models                   Transaction, Package, Item, User
database/seeders             users, packages, items, transactions
resources/views/app          SB Admin 2 layout, components and pages
routes/web.php               routes and role groups
```
