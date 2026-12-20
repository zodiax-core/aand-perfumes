# AAND PERFUMES — Laravel + XAMPP MySQL

Full e-commerce storefront, customer dashboard, order tracking, inventory management, store manager portal, and admin panel migrated to **Laravel 13** with **XAMPP MySQL**.

## Setup (XAMPP + Laravel)

1. Start **MySQL** (and optionally Apache) in the XAMPP Control Panel.
2. `.env` is pre-configured for XAMPP MySQL (`127.0.0.1:3306`, database `aand_perfumes`, user `root`, empty password).
3. Run migrations and demo seed data:
   ```sh
   C:\xampp\php\php.exe artisan migrate --seed
   ```
4. Start the Laravel development server:
   ```sh
   C:\xampp\php\php.exe artisan serve
   ```
5. Open `http://127.0.0.1:8000`.

## Demo Logins

| Role     | URL           | Email                       | Password       |
|----------|---------------|-----------------------------|----------------|
| Admin    | `/admin`      | `admin@aandperfumes.test`   | `Admin@12345`  |
| Customer | `/login`      | `customer@aandperfumes.test`| `Customer@123` |

**Change the admin password straight away** (Admin → Settings).
