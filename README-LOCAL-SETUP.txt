RESTROVA - XAMPP / LARAVEL SETUP
================================

IMPORTANT: This project uses MySQL so accounts appear in XAMPP phpMyAdmin.

1. Start Apache and MySQL from XAMPP Control Panel.
2. Open http://localhost/phpmyadmin and create a database named: restrova
   Choose utf8mb4_unicode_ci if phpMyAdmin asks for a collation.
3. Open the project folder in PowerShell (the folder containing artisan).
4. Copy .env.example to .env if .env does not exist. If .env already exists,
   edit its database settings to exactly these values:

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=restrova
   DB_USERNAME=root
   DB_PASSWORD=

   Also use SESSION_DRIVER=file, CACHE_STORE=file, QUEUE_CONNECTION=sync.
5. Run these commands one at a time:

   php artisan config:clear
   php artisan key:generate   (only if APP_KEY is empty)
   php artisan migrate --seed
   php artisan optimize:clear
   php artisan serve

6. Open http://127.0.0.1:8000

ADMIN LOGIN
-----------
Name: Haya
Email: haya@gmail.com
Password: Configure your admin password in the local .env file.

Admin account is created by the database seeder. Public registration always
creates a customer role; visitors cannot register themselves as admins.
Admin dashboard lists the accounts directly from the MySQL users table.

DATABASE VIEW
-------------
In phpMyAdmin select restrova > users. The name, email, phone, role and
created_at columns show each registered account. The admin row has role=admin.

VALIDATION NOTES
----------------
Account name and phone are validated in Laravel. The registration email is
unique. Password confirmation and minimum length are enforced server-side.
The reservation/contact/checkout UI applies required, email, phone, name,
city, and length constraints in the browser.

If MySQL reports access denied, set DB_USERNAME/DB_PASSWORD to the credentials
configured in your local XAMPP installation. Do not delete the database after
registration; doing so removes the stored accounts.
