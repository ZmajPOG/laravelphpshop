# MiniShop (Laravel&PHP)

A small Laravel CRUD app with a plain PHP health endpoint.  
**Tech:** PHP 8.0, Laravel 12 I think, SQLite (dev) / MySQL (prod), Blade.

## Features
- Products CRUD (admin), public catalog + detail
- Migrations + seeders
- Pagination + validation
- Model accessor (`price` from `price_cents`)
- Plain PHP health check: `public/health.php` → JSON `{ ok, driver, products, time }`

## Local setup (SQLite)
```bash
cp .env.example .env
# Set:
# DB_CONNECTION=sqlite
# DB_DATABASE=./database/database.sqlite
# DB_FOREIGN_KEYS=true
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate
php artisan db:seed --class=Database\\Seeders\\ProductSeeder
php artisan serve

Open: http://127.0.0.1:8000
and http://127.0.0.1:8000/health.php

MySQL (production)

Set in .env:

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...


Then run:

php artisan migrate --force
php artisan db:seed --class=Database\\Seeders\\ProductSeeder --force