<?php
declare(strict_types=1);

namespace App;

use League\Plates\Engine;

class View
{
    private static array $shared = [];
    private static ?Engine $engine = null;

    /**
     * Initialize Plates engine with base path
     */
    public static function setBasePath(string $path): void
    {
        self::$engine = new Engine($path);
    }

    /**
     * Share global data accessible in all views
     */
    public static function share(string $key, mixed $value): void
    {
        self::$shared[$key] = $value;
    }

    /**
     * Render a template with merged (global + local) data
     */
    public static function make(string $template, array $data = []): string
    {
        if (!self::$engine) {
            throw new \RuntimeException("View engine not initialized. Call View::setBasePath() in bootstrap.");
        }

        return self::$engine->render($template, array_merge(self::$shared, $data));
    }
}
