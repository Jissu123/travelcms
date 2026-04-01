# TravelCMS (Laravel) Starter – Frontend + Admin Panel (Bootstrap 5)

This is a **starter overlay** (project files) for a new Laravel project that contains:
- ✅ Public frontend: Home, Packages list, Package detail, Contact
- ✅ Admin panel: Dashboard + CRUD (Destinations, Packages)
- ✅ Simple auth (Bootstrap login) + Admin middleware
- ✅ DB migrations + seeders (creates an admin user + demo content)

## 1) Requirements
- PHP **8.2+** (Laravel 12 supports PHP 8.2–8.5) citeturn1view1
- Composer
- MySQL (or any supported DB)

## 2) Create a fresh Laravel project
Recommended (Laravel 12):

```bash
composer create-project laravel/laravel travelcms "^12.0"
cd travelcms
```

> Laravel 13 is scheduled for Q1 2026; Laravel 12 is currently fully supported. citeturn1view1

## 3) Copy these starter files into your Laravel project
- Unzip this folder and **merge** it into your Laravel root.
- Overwrite files when asked (mainly `routes/web.php`).

## 4) Install dependencies (optional)
This starter uses only core Laravel features. No extra packages required.

## 5) Configure `.env`
Set your DB:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=travelcms
DB_USERNAME=root
DB_PASSWORD=
```

## 6) Run migrations + seed
```bash
php artisan migrate
php artisan db:seed
```

### Default admin login
- URL: `/admin`
- Email: `admin@travelcms.test`
- Password: `Admin@12345`

## 7) Run
```bash
php artisan serve
```

---

## What you get
### Frontend
- `/` Home
- `/packages` Packages list
- `/packages/{slug}` Package detail
- `/contact` Contact page + enquiry submit

### Admin
- `/admin` Dashboard
- `/admin/destinations` Manage destinations
- `/admin/packages` Manage packages

---

## Notes
- File uploads are not wired yet (we keep it simple). Image fields are stored as URL / path.
- You can easily connect it to your existing UI and DB later.
