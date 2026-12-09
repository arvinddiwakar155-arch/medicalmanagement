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


# Medical Management System - Backend Setup (Hindi)

## Is ZIP mein kya complete kiya gaya hai
- Login/logout aur authenticated routes.
- Categories: create, list, edit, update, delete.
- Companies: create, list, edit, update, delete.
- Medicines: create, list, edit, update, delete; category/company dropdown database se.
- Customers: create, list, inline edit/update, delete.
- Suppliers: create, list, inline edit/update, delete.
- Profile: logged-in user ka name, email, phone, designation aur optional avatar update.
- Change password: current password verify, new password confirmation.
- Dashboard controller mein database totals.

## Setup - pehli baar
1. ZIP extract karein aur VS Code mein `medicalmanagement` folder open karein.
2. XAMPP se Apache aur MySQL start karein.
3. phpMyAdmin mein `medical_management` naam ka database banayein (ya `.env` mein apne database ka exact naam likhein).
4. `.env` file mein `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=medical_management`, `DB_USERNAME=root`, `DB_PASSWORD=` set karein.
5. Terminal mein project folder ke andar ye commands chalayein:

```bash
composer install
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan db:seed --class=AdminSeeder
php artisan storage:link
php artisan optimize:clear
php artisan serve
```

6. Browser mein `http://127.0.0.1:8000` kholein.
7. Default login: `admin@gmail.com` / `admin`. Login ke baad sabse pehle Profile aur Change Password se apni details/password update karein.

## Kaam kis order mein karna hai
1. Login karein.
2. Categories page par kam se kam ek category add karein.
3. Companies page par kam se kam ek company add karein.
4. Medicines page par medicine add karein; category aur company pehle se honi chahiye.
5. Suppliers aur Customers add karein.
6. Profile update karein; avatar upload ke liye `storage:link` command zaroor chalayein.
7. Change Password page par current password `admin` dekar naya password set karein.
8. Har page par create, edit/update aur delete actions test karein.

## Important notes
- Existing `.env` ko ZIP mein overwrite nahi kiya gaya. Aapke original `.env` mein database ka naam `medical_management` tha; isi ko setup steps mein rakha gaya hai.
- `php artisan migrate:fresh` use na karein; ye existing tables/data delete kar deta hai.
- Medicine category/company fields database mein IDs save karte hain.
- Customer/Supplier edit form table row ke Edit dropdown (`Edit`) ke andar hai.
- Production par deploy karne se pehle default admin password badlein aur `.env` ko public repository mein upload na karein.
