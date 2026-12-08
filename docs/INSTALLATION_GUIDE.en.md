# Naqaha Pharmacy Management System - Installation Guide

This guide explains how to install and run **Naqaha (Pharmacy Management System)** locally (Laragon/XAMPP) or on hosting, including database setup and the large medicines dictionary seeder.

> This guide includes screenshots from the project (docs/installation/).

---

## 1) Requirements

### Server / Machine Requirements
- PHP **8.2+**
- Composer
- MySQL 5.7+ / MariaDB (optional) or SQLite (default)
- Apache/Nginx (or Laragon/XAMPP)
- Common PHP extensions: mbstring, openssl, pdo, pdo_sqlite or pdo_mysql, 	okenizer, xml, ctype, json, ileinfo

### Optional (for frontend build)
- Node.js + npm (only needed if you want to run 
pm run build)
- Git

---

## 2) Install on a Local Server (Laragon / XAMPP)

### Option A: Laragon (Recommended on Windows)
1. Copy the project folder to:
   C:\laragon\www\pharmacy-system
2. Start Laragon.
3. Open a terminal inside the project folder.

### Option B: XAMPP
1. Copy the project folder to:
   C:\xampp\htdocs\pharmacy-system
2. Start Apache (and MySQL if you will use MySQL).
3. Open a terminal inside the project folder.

### Screenshot (Login screen)
![Login](installation/step-02.png)

---

## 3) Environment File (.env)

1. Copy the example env file:
   `ash
   copy .env.example .env
   `
   (or cp .env.example .env on Linux/Mac)

2. Edit .env:

`env
APP_NAME="Naqaha"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost/pharmacy-system/public
`

> If you use php artisan serve, set:
> APP_URL=http://127.0.0.1:8000

---

## 4) Database Setup

## Option 1 (Default): SQLite (Easiest)
The project is configured for SQLite by default.

In .env:
`env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
`

Make sure this file exists:
database/database.sqlite

If it does not exist, create an empty file with that name.

## Option 2: MySQL
1. Create a database (e.g. pharmacy_system) with collation utf8mb4_unicode_ci.
2. Update .env:

`env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pharmacy_system
DB_USERNAME=root
DB_PASSWORD=
`

### Screenshot (Dashboard)
![Dashboard](installation/step-03.png)

---

## 5) Install Dependencies

Inside the project folder:

`ash
composer install
`

Generate app key:

`ash
php artisan key:generate
`

### (Optional) Frontend assets
The project can run locally with included assets, but if you want to build:
`ash
npm install
npm run build
`

> If you see Cannot find package 'vite', run 
pm install first.

---

## 6) Migrate & Seed Demo Data

### Run migrations
`ash
php artisan migrate
`

### Seed demo data
`ash
php artisan db:seed
`

Demo admin account:
- Employee Code: 1001
- Password: 12345678

### Screenshot (Medicines page)
![Medicines](installation/step-04.png)

---

## 7) Seed a Large Medicines Dictionary (5000+ Medicines)

The project includes a dedicated seeder to populate a large medicines dictionary (**5000+ medicines**) for demo/testing.

### Command
`ash
php artisan db:seed --class=MedicineDictionarySeeder
`

### What this seeder does
- Inserts a large medicines dictionary (target: 5200+ medicines).
- Avoids duplicates (skips names that already exist).
- Uses the first existing unit type; if none exists, it creates a default one.

### Notes
- Run it after php artisan migrate.
- Safe to run again (it will not duplicate names and will stop when target is reached).

### Screenshot (Stock page)
![Stock](installation/step-11.png)

---

## 8) Run the Project

### Option A: Laragon/XAMPP (Apache)
Open:
http://localhost/pharmacy-system/public

### Option B: Laravel built-in server
`ash
php artisan serve
`
Then open:
http://127.0.0.1:8000

### Demo login
- Employee Code: 1001
- Password: 12345678

### Screenshot (Invoice create)
![Invoice](installation/step-12.png)

---

## 9) (Optional) cPanel Deployment

1. Upload project files to the server.
2. Set Document Root to public/.
3. Create a MySQL database and user.
4. Update .env with production/database settings.
5. Run:
`ash
composer install --no-dev
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
`
6. Ensure write permissions for:
storage/ and ootstrap/cache/

---

## 10) Quick Customization

- App name: .env (APP_NAME) and config/app.php
- Logo: public/images/logo.svg
- Login background: public/images/login-bg.svg
- Default medicine image: public/images/medicines.svg
- Styles/UI: Blade views + Tailwind CSS

---

## 11) Troubleshooting

### Page loads without styles
- Make sure APP_URL is correct (especially under a subfolder in Laragon).
- Run:
`ash
php artisan optimize:clear
`
- Hard refresh browser (Ctrl+F5).

### 404 on /public
- Make sure the URL ends with /public when using Apache.
- Or use php artisan serve.

### Database error
- Check DB settings in .env.
- For SQLite, make sure database/database.sqlite exists.
- Then run:
`ash
php artisan migrate
`

### Permissions/cache issues
`ash
php artisan optimize:clear
`

---

## 12) More Screenshots

### Users
![Users](installation/step-05.png)

### User Permissions
![Permissions](installation/step-06.png)

### Reports / Inventory
![Reports](installation/step-16.png)

---

## Notes
- The system supports Arabic/RTL.
- Do not commit .env to GitHub.
