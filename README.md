# Restaurant Management System

Laravel-based restaurant management app with roles for Admin, Waiter, Chef, and Baresta. Handles orders, payments, food/drink catalog, and employee management.

## Tech stack

- **Backend:** PHP 8.2+, Laravel 11
- **Frontend:** Blade, Vite, Tailwind
- **Database:** MySQL (config supports `mysql`, `mysql_local`, `mysql_remote`)

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm
- MySQL 8 (or MariaDB)

## Installation

```bash
git clone <repo-url>
cd restaurant_management_system
composer install
cp env .env
php artisan key:generate
```

Configure `.env` database (e.g. `DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Create the database in MySQL, then:

```bash
php artisan migrate
php artisan db:seed
npm install
npm run dev
```

In another terminal:

```bash
php artisan serve
```

Open **http://127.0.0.1:8000** (or the URL shown). For frontend assets, ensure `npm run dev` is running or run `npm run build` for production.

## Default credentials

| Purpose | Username | Password |
|--------|----------|----------|
| Admin login (login page) | `admin` | `2016@2024Res` |
| Landing page modal (WAITER / KITCHEN / BARESTA links) | — | `123456` |

Admin is created by `php artisan db:seed`. Employee (waiter/baresta/chef) accounts are in the `employees` table; set their `password` in DB or via admin UI if you add that flow.

## Roles and entry points

- **Landing (`/`):** Choose WAITER, KITCHEN, BARESTA (modal password `123456`) or ADMIN (goes to login).
- **Admin:** `/login-page` → login as `admin` → dashboard at `/admin` (foods, waiters, orders, payments, tags, change employee password).
- **Waiter:** After modal, select waiter → waiter page (orders, food/drink).
- **Chef (Kitchen):** After modal → kitchen orders view.
- **Baresta:** After modal → bar orders view.

## PHP 8.5 note

On PHP 8.5+, `config/database.php` uses a compatibility shim for `PDO::MYSQL_ATTR_SSL_CA`; no action needed. If you patch `vendor/laravel/framework/config/database.php`, that patch is overwritten on `composer update`.

## License

MIT
