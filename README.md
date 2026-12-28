# RESTROVA

RESTROVA is a Laravel 12 restaurant website. The Laravel application is served through `public/index.php`; do not open a standalone HTML file directly.

## Requirements

- PHP 8.2+
- Composer
- A supported database (SQLite is configured by default; MySQL can also be configured)

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

For SQLite, create `database/database.sqlite` if it does not exist, then run:

```bash
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Admin account

- Email: `haya@gmail.com`
- Password: Configure your admin password in the local .env file.

The `AdminSeeder` is idempotent. It creates/updates the Haya administrator and changes any other existing admin-role account to customer, ensuring one admin account remains. Public registration always creates customer accounts and cannot grant admin access.

## Authentication behavior

- Visitors must register before they can log in.
- Registration validates the name, normalized email, password length, password confirmation, and unique email, then saves the account to the database.
- Registration does not automatically sign the user in. The user must log in after registration.
- Duplicate email registrations are rejected, including case variants.
- Incorrect Haya admin password returns a password-field error: `Try again. Admin password is incorrect.`
- The admin dashboard displays registered users, roles, and registration dates from the database.
- Login and registration endpoints have request throttling; sessions are regenerated on login and invalidated on logout.

## Scope note

This update makes authentication and user/account records database-backed. The original menu, orders, reservation, contact, and chart interactions remain front-end demo flows and have not been converted into full database modules.

Before public deployment, change the requested simple admin password, set `APP_DEBUG=false`, use HTTPS, and configure secure database credentials.
