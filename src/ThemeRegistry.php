<?php

namespace GordeevPro\StarterKit\Themes;

use Illuminate\Container\Attributes\Singleton;
use InvalidArgumentException;

#[Singleton]
class ThemeRegistry
{
    private array $themes = [];

    public function register(string $id, array $theme): void
    {
        if (! preg_match('/\A[a-z][a-z0-9-]*\z/', $id) || isset($this->themes[$id])) {
            throw new InvalidArgumentException("Invalid or duplicate frontend theme: {$id}");
        }

        $this->themes[$id] = $theme;
    }

    public function all(): array
    {
        $themes = $this->themes;
        uasort($themes, fn (array $a, array $b): int => ($a['order'] ?? 100) <=> ($b['order'] ?? 100));

        return $themes;
    }
}
