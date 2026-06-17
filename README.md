<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>


## Installation & Running
1. unzip this file
2. use command for migration 'php artisan serve'

## Usage
1. registration your account.
2. login with your account.
3. create, read, edit, delete your data in products and task.

## Route List

GET|HEAD  / ................................................................................................... home › routes/web.php:12
  POST      _boost/browser-logs ................................ boost.browser-logs › vendor/laravel/boost/src/BoostServiceProvider.php:92
  GET|HEAD  dashboard ...................................................................................... dashboard › routes/web.php:15
  GET|HEAD  login ................................................................................... login › AuthController@showLoginForm
  POST      login ................................................................................................... AuthController@login
  POST      logout ........................................................................................ logout › AuthController@logout
  GET|HEAD  products ........................................................................... products.index › ProductsController@index
  POST      products ........................................................................... products.store › ProductsController@store
  GET|HEAD  products/create .................................................................. products.create › ProductsController@create
  DELETE    products/{id} .................................................................. products.destroy › ProductsController@destroy
  PUT       products/{id} .................................................................... products.update › ProductsController@update
  GET|HEAD  products/{id}/edit ................................................................... products.edit › ProductsController@edit
  GET|HEAD  register ...................................................................... register › AuthController@showRegistrationForm
  POST      register ............................................................................................. AuthController@register
  GET|HEAD  storage/{path} .......... storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:111
  PUT       storage/{path} ... storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:119
  GET|HEAD  tasks .................................................................................... tasks.index › TasksController@index
  POST      tasks .................................................................................... tasks.store › TasksController@store
  GET|HEAD  tasks/create ........................................................................... tasks.create › TasksController@create
  DELETE    tasks/{id} ........................................................................... tasks.destroy › TasksController@destroy
  PUT       tasks/{id} ............................................................................. tasks.update › TasksController@update
  GET|HEAD  tasks/{id}/edit ............................................................................ tasks.edit › TasksController@edit
  GET|HEAD  up ............................... vendor/laravel/framework/src/Illuminate/Foundation/Configuration/ApplicationBuilder.php:224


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

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
