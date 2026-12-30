# Larastart-Kit

Larastart-Kit is a starter kit for Laravel that provides an admin template like Stisla, AdminLTE, etc, customized for Laravel. With Larastart-Kit, you can easily set up and use an admin template in your Laravel project.

## Features
- Integration with Laravel
- Easy installation via Composer
- Artisan command for selecting an admin template

## Admin Templates
- [Stisla](https://github.com/stisla/stisla)
- [AdminLTE](https://github.com/ColorlibHQ/AdminLTE)
- [ArchitectUI](https://github.com/DashboardPack/architectui-html-theme-free)

## Installation
To install Larastart-Kit in your Laravel project, run the following command in the terminal:

```sh
composer require larastart/laravel-staterkit:@dev
```

After the installation is complete, use the following command to select and install the desired admin template:

```sh
php artisan larastart:install
```

Or specify the stack directly (`stisla`, `adminlte`, or `architectui`):

```sh
php artisan larastart:install adminlte
php artisan larastart:install architectui
```

Follow the on-screen instructions to complete the installation process.

## Documentation

For more detailed information on how to use Admin Template, please refer to the documentation of the admin template you have chosen.

## Contribution
If you would like to contribute to the development of Larastart-Kit, please fork this repository and create a pull request with the changes you want to add.

## License
This project is released under the MIT license.


