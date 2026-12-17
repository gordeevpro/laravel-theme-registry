![Theme Registry для Laravel от Gordeev.Pro](docs/cover.jpg)

# Theme Registry для Laravel

Реестр именованных тем оформления для Laravel: регистрация метаданных, переводов и публикация статических файлов тем с полным контролем рендеринга на стороне приложения.

**Laravel 13** · PHP 8.4+ · Apache-2.0 · [English documentation](README.md)

![Пример темы Journal, зарегистрированной через ThemeRegistry](docs/preview.webp)

*Пример темы оформления, подключённой через `ThemeRegistry`. Библиотека управляет регистрацией и публикацией файлов, а базовые шаблоны и переключатель тем остаются в приложении.*

## Установка

Установите пакет через Composer:

```sh
composer require gordeevpro/laravel-theme-registry
```

## Использование

Создайте сервис-провайдер темы, унаследованный от `ThemeServiceProvider`, и укажите его в секции `extra.laravel.providers` в `composer.json` пакета темы. В каталоге темы разместите `public/theme.css`, `public/preview.webp` и файл переводов `lang/en/theme.php` с названием и палитрой.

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

Опубликуйте статические файлы зарегистрированных тем в `public/`:

```sh
php artisan vendor:publish --tag=starter-kit-themes
```

## Проверка работы

Получите `GordeevPro\StarterKit\Themes\ThemeRegistry` из контейнера Laravel и проверьте результат `all()`: тема `catalog` должна присутствовать в списке с заданным порядком сортировки. Попытка зарегистрировать два пакета с одинаковым идентификатором отклоняется автоматически.

## Совместимость

Пакет проверен автономно на Laravel 13 и PHP 8.4+. Он не требует Filament или установки Gordeev Starter Kit целиком и сохраняет пространство имён `GordeevPro\StarterKit` для совместимости с существующими проектами.

## Поддержка проекта

Пакет распространяется бесплатно под лицензией Apache 2.0. Если он экономит время вашей команде в продакшене, поддержать выпуск обновлений совместимости и развитие документации можно на Boosty:

[![Поддержать на Boosty](https://img.shields.io/badge/%D0%9F%D0%BE%D0%B4%D0%B4%D0%B5%D1%80%D0%B6%D0%B0%D1%82%D1%8C_%D0%BD%D0%B0-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

[Лицензия Apache-2.0](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
