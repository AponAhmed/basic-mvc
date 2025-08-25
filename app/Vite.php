<?php

declare(strict_types=1);

namespace App;

class Vite
{
    private static bool $isDev = false;
    private static string $devUrl = 'http://localhost:5173';
    private static ?array $manifest = null;

    /**
     * Set development mode (dev server)
     */
    public static function setDevMode(bool $dev): void
    {
        self::$isDev = $dev;
        //var_dump('Dev mode: ' . ($dev ? 'ON' : 'OFF'));
    }

    /**
     * Load manifest from public/build/.vite/manifest.json
     */
    private static function loadManifest(): void
    {
        if (self::$manifest !== null) return;

        $manifestPath = __DIR__ . '/../public/build/.vite/manifest.json';
        if (!file_exists($manifestPath)) {
            throw new \RuntimeException("Vite manifest.json not found at {$manifestPath}. Run npm run build.");
        }

        self::$manifest = json_decode(file_get_contents($manifestPath), true);
    }

    /**
     * Get asset URL from manifest
     * $path should match the "src" in manifest: e.g. "resources/assets/css/app.css"
     */
    public static function assets(string $path): string
    {
        if (self::$isDev) {
            return self::$devUrl . '/' . ltrim(str_replace('resources/assets/', '', $path), '/');
        }

        self::loadManifest();

        // Convert to manifest key format
        $manifestKey = str_replace('resources/assets/', '', $path);

        $entry = self::$manifest[$manifestKey] ?? null;

        if (!$entry) {
            throw new \RuntimeException("Vite manifest entry not found for: {$path}");
        }

        return '/build/' . ltrim($entry['file'], '/');
    }
}
