<p align="center">
  <img src="docs/images/banner.jpg" alt="Larastart-Kit Banner" width="100%">
</p>

<h1 align="center">Larastart-Kit</h1>

<p align="center">
  A Laravel starter kit package that scaffolds ready-to-use admin dashboard templates (<strong>Stisla</strong>, <strong>AdminLTE</strong>, <strong>ArchitectUI</strong>, and <strong>TablerUI</strong>) with built-in authentication, Blade layouts, and local static assets.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-%5E8.2-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Laravel-11%20%7C%2012%20%7C%2013-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 11 | 12 | 13">
  <img src="https://img.shields.io/badge/Templates-4%20Included-4F46E5?style=for-the-badge" alt="4 Templates">
  <img src="https://img.shields.io/badge/License-MIT-10B981?style=for-the-badge" alt="MIT License">
</p>

---

## Features

- **Multi-Template Support** — Choose between **Stisla**, **AdminLTE v3.2**, **ArchitectUI**, or **TablerUI** in a single Artisan command.
- **Ready-to-Use Authentication** — Includes Login & Register views, FormRequests, Controllers, and auth routes out of the box.
- **Blade Layout & Components** — Pre-configured `<x-app-layout>` and `<x-auth-layout>` components with modular `header`, `sidebar`, and `footer` partials.
- **Self-Contained Assets** — All CSS, JS, fonts, and vendor libraries are bundled locally under `public/` so your app works immediately without extra build steps.

---

## Available Admin Templates

### 1. Stisla
Clean, modern admin template built on Bootstrap 4 with rich UI components and SweetAlert integration.

![Stisla Preview](docs/images/stisla-preview.png)

```sh
php artisan larastart:install stisla
```

---

### 2. AdminLTE
Classic, battle-tested admin dashboard built on Bootstrap 4 with FontAwesome, OverlayScrollbars, iCheck, and SweetAlert2.

![AdminLTE Preview](docs/images/adminlte-preview.png)

```sh
php artisan larastart:install adminlte
```

---

### 3. ArchitectUI
Modern, responsive Bootstrap 5 admin template featuring clean cards, gradient accents, and bundled Vite assets.

![ArchitectUI Preview](docs/images/architectui-preview.webp)

```sh
php artisan larastart:install architectui
```

### 4. TablerUI
Modern, open-source Bootstrap 5 admin template with crisp typography, dark sidebar, and Tabler Icons.

![TablerUI Preview](docs/images/tabler-preview.png)

```sh
php artisan larastart:install tabler
```

---

## Installation

Install **Larastart-Kit** in your Laravel project via Composer:

```sh
composer require larastart/laravel-staterkit:@dev
```

Run the interactive installer to pick your preferred admin template:

```sh
php artisan larastart:install
```

Or pass the stack name directly (`stisla`, `adminlte`, `architectui`, or `tabler`):

```sh
php artisan larastart:install adminlte
```

## What Gets Installed

When you run `php artisan larastart:install`, the package scaffolds:

- `app/Http/Controllers/Auth/` — `AuthenticatedSessionController` & `RegisterUserController`
- `app/Http/Requests/Auth/` — `LoginRequest` & `RegisterRequest`
- `app/View/Components/` — `AppLayout` & `AuthLayout`
- `resources/views/` — `dashboard.blade.php`, `auth/login.blade.php`, `auth/register.blade.php`, layouts, and components
- `routes/` — `web.php` & `auth.php`
- `public/` — Static CSS, JS, fonts, icons, and template images

## Documentation

For detailed UI component usage and customization, refer to the official documentation of the template you selected:

- [Stisla Documentation](https://github.com/stisla/stisla)
- [AdminLTE Documentation](https://github.com/ColorlibHQ/AdminLTE)
- [ArchitectUI Documentation](https://github.com/DashboardPack/architectui-html-theme-free)
- [Tabler Documentation](https://github.com/tabler/tabler)

## Contribution

Contributions are welcome! Feel free to fork this repository and submit a pull request with improvements or new template integrations.

## License

This project is open-sourced software licensed under the [MIT license](LICENSE).
