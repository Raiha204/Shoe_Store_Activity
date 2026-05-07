# Shoe Store Management System

This repository contains a Laravel-based Shoe Store Management System implementing:

- Login management using Laravel authentication scaffolding (Breeze).
- Shoe product management (CRUD): sneakers, running shoes, sandals, boots, formal.
- Order management: create orders with multiple products, auto-calculate totals.
- Payment management: record payments, compute balances and statuses.

Quick setup (local development):

1. Install PHP dependencies:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

2. Create a local SQLite database file (or adjust `.env` for MySQL):

Linux / macOS:
```bash
touch database/database.sqlite
```

Windows (PowerShell):
```powershell
New-Item -ItemType File database/database.sqlite -Force
```

Or via PHP:
```bash
php -r "file_put_contents('database/database.sqlite','');"
```

3. Run migrations and seed sample data:

```bash
php artisan migrate --seed
```

4. Run tests:

```bash
php artisan test
```

5. Serve the app:

```bash
php artisan serve
```

Key files

- Routes: [routes/web.php](routes/web.php)
- Controllers: [app/Http/Controllers/ShoeProductController.php](app/Http/Controllers/ShoeProductController.php), [app/Http/Controllers/OrderController.php](app/Http/Controllers/OrderController.php), [app/Http/Controllers/PaymentController.php](app/Http/Controllers/PaymentController.php)
- Models: [app/Models/ShoeProduct.php](app/Models/ShoeProduct.php), [app/Models/order.php](app/Models/order.php), [app/Models/payment.php](app/Models/payment.php), [app/Models/OrderItem.php](app/Models/OrderItem.php)
- Views: [resources/views/shoe_products](resources/views/shoe_products), [resources/views/orders](resources/views/orders), [resources/views/payments](resources/views/payments)

Notes

- A seed user is created by default in [database/seeders/DatabaseSeeder.php](database/seeders/DatabaseSeeder.php). Use the registration page to create additional users if needed.
- Routes for products, orders and payments are registered under the `auth` middleware in [routes/web.php](routes/web.php).

Next steps you may want:

- Add role-based access for admin-only operations.
- Improve UI/UX and add pagination/search for products.
- Add export or reporting features for sales data.
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
