# Ecommerce

An e-commerce web application built with the Laravel framework. Customers can browse products, manage their accounts, and pay online, while administrators manage the store from a dashboard.

## Features

- User registration, login, and account management (Laravel Jetstream)
- Product catalogue with categories
- Shopping cart and checkout
- Online payments with Paystack
- Customer accounts with saved addresses
- Admin dashboard with role-based access
- Responsive design that works on phones and desktops


## Tech Stack

- **Backend:** PHP 8.2, Laravel
- **Frontend:** Blade, Livewire, HTML5, CSS3, JavaScript, Bootstrap
- **Database:** MySQL
- **Authentication:** Laravel Jetstream
- **Payments:** Paystack API
- **Local environment:** XAMPP

## Screenshots


```

```

## Getting Started

### Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL (XAMPP works well on Windows)

### Installation

1. Clone the repository

   ```
   git clone https://github.com/ugwokecelestine/Ecommerce.git
   cd Ecommerce
   ```

2. Install PHP dependencies

   ```
   composer install
   ```

3. Install frontend dependencies and build assets

   ```
   npm install
   npm run build
   ```

4. Create your environment file and generate the app key

   ```
   copy .env.example .env
   php artisan key:generate
   ```

   On macOS or Linux, use `cp .env.example .env` instead of `copy`.

5. Create a MySQL database, then update these values in `.env`

   ```
   DB_DATABASE=your_database_name
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Add your Paystack keys to `.env`

   ```
   PAYSTACK_PUBLIC_KEY=your_public_key
   PAYSTACK_SECRET_KEY=your_secret_key
   ```

7. Run the migrations 

   ```
   php artisan migrate 
   ```

8. Start the development server

   ```
   php artisan serve
   ```

   Open http://localhost:8000 in your browser.

## Usage

- Register a new account to shop as a customer.
- Log in with an admin account to reach the dashboard.

```
Email: admin@example.com
Password: password
```

## Project Structure

```
app/         Application logic (models, controllers, Livewire components)
database/    Migrations and seeders
resources/   Blade views, CSS, and JavaScript
routes/      Web routes
public/      Public assets and entry point
```

## Author

**Ugwoke Onyedikachi Celestine**
Full-Stack Developer, Enugu, Nigeria

- Email: ugwokeonyedikach25@gmail.com
- LinkedIn: https://www.linkedin.com/in/ugwokeonyedikachi
- Portfolio: https://ugwokecelestine.github.io/portfolio.github.io/

## License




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
=======
# Ecommerce
An Ecommerce web application system built with Laravel Framework
>>>>>>> fa5d9594a7b9f475c5d8d1a1a60037619d2c6bb5
