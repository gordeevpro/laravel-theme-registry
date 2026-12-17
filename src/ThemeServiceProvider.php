<?php

namespace GordeevPro\StarterKit\Themes;

use Illuminate\Support\ServiceProvider;

abstract class ThemeServiceProvider extends ServiceProvider
{
    protected function registerTheme(string $id, string $path, array $options): void
    {
        $namespace = 'starter-kit-theme-' . $id;
        $assets = "vendor/starter-kit-themes/{$id}";

        $this->app->make(ThemeRegistry::class)->register($id, [
            'name' => $namespace . '::theme.name',
            'palette' => $namespace . '::theme.palette',
            'stylesheet' => $assets . '/theme.css',
            'preview' => $assets . '/preview.webp',
            ...$options,
        ]);

        $this->loadTranslationsFrom($path . '/lang', $namespace);
        $this->publishes([$path . '/public' => public_path($assets)], 'starter-kit-themes');
    }
}
