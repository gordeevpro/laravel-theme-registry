![Theme Registry for Laravel by Gordeev.Pro](docs/cover.jpg)

# Theme Registry for Laravel

Register named frontend themes, translations, and publishable static assets in Laravel while leaving layout rendering and theme switching under full control of the host application.

**Laravel 13** · PHP 8.4+ · Apache-2.0 · [Русская инструкция](README.ru.md)

![Journal theme registered by the host application](docs/preview.webp)

*Example frontend theme registered through `ThemeRegistry`. The registry manages metadata and asset publishing without bundling concrete themes.*

## Installation

Install the package via Composer:

```sh
composer require gordeevpro/laravel-theme-registry
```

## Usage

Create a service provider in your theme package extending `ThemeServiceProvider`, and list it under `extra.laravel.providers` in the theme's `composer.json`. Include `public/theme.css`, `public/preview.webp`, and `lang/en/theme.php` (returning the theme name and palette metadata).

```php
use GordeevPro\StarterKit\Themes\ThemeServiceProvider;

class CatalogThemeProvider extends ThemeServiceProvider
{
    public function boot(): void
    {
        $this->registerTheme('catalog', dirname(__DIR__), ['order' => 40]);
    }
}
```

Publish registered theme assets into your application's public directory:

```sh
php artisan vendor:publish --tag=starter-kit-themes
```

## Verification

Resolve `GordeevPro\StarterKit\Themes\ThemeRegistry` from the container and inspect `all()` to confirm your `catalog` theme is registered with its display order and metadata. Attempting to register a duplicate theme identifier throws an exception.

## Compatibility

Tested standalone with Laravel 13 and PHP 8.4+. The package does not require Filament or the full Gordeev Starter Kit application and keeps the `GordeevPro\StarterKit` namespace for backward compatibility.

## Support

This package is open source and free to use under the Apache 2.0 license. If it saves your team time in production, you can support ongoing maintenance and compatibility releases on Boosty:

[![Support on Boosty](https://img.shields.io/badge/Support_on-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

[Apache-2.0 license](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
