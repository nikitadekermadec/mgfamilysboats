<?php

declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Session;
use App\Services\SettingService;

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        $base = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__);
        return $path === '' ? $base : $base . DIRECTORY_SEPARATOR . ltrim($path, '/');
    }
}

if (!function_exists('app_path')) {
    function app_path(string $path = ''): string
    {
        return base_path('app' . ($path ? '/' . ltrim($path, '/') : ''));
    }
}

if (!function_exists('storage_path')) {
    function storage_path(string $path = ''): string
    {
        return base_path('storage' . ($path ? '/' . ltrim($path, '/') : ''));
    }
}

if (!function_exists('public_path')) {
    function public_path(string $path = ''): string
    {
        return base_path('public' . ($path ? '/' . ltrim($path, '/') : ''));
    }
}

if (!function_exists('load_env')) {
    function load_env(string $filePath): void
    {
        if (!is_file($filePath)) {
            return;
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            [$name, $value] = array_pad(explode('=', $line, 2), 2, '');
            $name = trim($name);
            $value = trim($value);

            if ($name === '') {
                continue;
            }

            if ((str_starts_with($value, '"') && str_ends_with($value, '"')) || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                $value = substr($value, 1, -1);
            }

            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
            putenv(sprintf('%s=%s', $name, $value));
        }
    }
}

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

        if ($value === false || $value === null || $value === '') {
            return $default;
        }

        return match (strtolower((string) $value)) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'null', '(null)' => null,
            default => $value,
        };
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        static $configs = [];

        [$file, $nestedKey] = array_pad(explode('.', $key, 2), 2, null);

        if (!isset($configs[$file])) {
            $configFile = base_path('config/' . $file . '.php');
            $configs[$file] = is_file($configFile) ? require $configFile : [];
        }

        if ($nestedKey === null) {
            return $configs[$file] ?: $default;
        }

        $value = $configs[$file];
        foreach (explode('.', $nestedKey) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }
}

if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('supported_locales')) {
    function supported_locales(): array
    {
        $locales = (array) config('i18n.locales', []);

        return $locales !== [] ? $locales : [
            'fr' => ['label' => 'Français', 'short' => 'FR', 'flag' => '🇫🇷', 'html' => 'fr', 'intl' => 'fr-FR'],
        ];
    }
}

if (!function_exists('current_locale')) {
    function current_locale(): string
    {
        $supported = supported_locales();
        $default = (string) config('i18n.default', 'fr');
        $default = isset($supported[$default]) ? $default : array_key_first($supported);
        $requested = (string) ($_GET['lang'] ?? $_POST['_lang'] ?? '');

        if ($requested !== '' && isset($supported[$requested])) {
            Session::set('_front_locale', $requested);
            return $requested;
        }

        $sessionLocale = (string) Session::get('_front_locale', '');

        return isset($supported[$sessionLocale]) ? $sessionLocale : (string) $default;
    }
}

if (!function_exists('locale_info')) {
    function locale_info(?string $locale = null): array
    {
        $supported = supported_locales();
        $locale = $locale ?: current_locale();

        return (array) ($supported[$locale] ?? $supported[(string) config('i18n.default', 'fr')] ?? reset($supported));
    }
}

if (!function_exists('i18n_value')) {
    function i18n_value(string $key, mixed $default = null, ?string $locale = null): mixed
    {
        $locale = $locale ?: current_locale();
        $translations = (array) config('i18n.translations', []);
        $fallbackLocale = (string) config('i18n.default', 'fr');

        if (array_key_exists($key, (array) ($translations[$locale] ?? []))) {
            return $translations[$locale][$key];
        }

        if (array_key_exists($key, (array) ($translations[$fallbackLocale] ?? []))) {
            return $translations[$fallbackLocale][$key];
        }

        return $default ?? $key;
    }
}

if (!function_exists('t')) {
    function t(string $key, array $replace = [], ?string $default = null): string
    {
        $value = i18n_value($key, $default ?? $key);
        $text = is_scalar($value) ? (string) $value : ($default ?? $key);

        foreach ($replace as $name => $replacement) {
            $text = str_replace(':' . $name, (string) $replacement, $text);
        }

        return $text;
    }
}

if (!function_exists('t_array')) {
    function t_array(string $key, array $default = []): array
    {
        $value = i18n_value($key, $default);

        return is_array($value) ? $value : $default;
    }
}

if (!function_exists('localized_path')) {
    function localized_path(string $path = '', array $query = [], ?string $locale = null, bool $forceLang = false): string
    {
        if (preg_match('/^(?:https?:)?\/\//', $path) === 1 || str_starts_with($path, 'mailto:') || str_starts_with($path, 'tel:')) {
            return $path;
        }

        $locale = $locale ?: current_locale();
        $defaultLocale = (string) config('i18n.default', 'fr');
        $fragment = '';

        if (str_contains($path, '#')) {
            [$path, $fragment] = explode('#', $path, 2);
        }

        $existingQuery = [];
        if (str_contains($path, '?')) {
            [$path, $queryString] = explode('?', $path, 2);
            parse_str($queryString, $existingQuery);
        }

        $path = $path === '' ? '/' : $path;
        $params = array_merge($existingQuery, $query);

        if ($forceLang || $locale !== $defaultLocale) {
            $params['lang'] = $locale;
        } else {
            unset($params['lang']);
        }

        $queryString = http_build_query($params);

        return $path . ($queryString !== '' ? '?' . $queryString : '') . ($fragment !== '' ? '#' . $fragment : '');
    }
}

if (!function_exists('localized_url')) {
    function localized_url(string $path = '', array $query = [], ?string $locale = null, bool $forceLang = false): string
    {
        return url(localized_path($path, $query, $locale, $forceLang));
    }
}

if (!function_exists('production_url')) {
    function production_url(string $path = ''): string
    {
        $configuredUrl = trim((string) config('app.production_url', 'https://mgfamilysboats.fr'));
        $base = rtrim($configuredUrl !== '' ? $configuredUrl : 'https://mgfamilysboats.fr', '/');
        $trimmedPath = ltrim($path, '/');

        return $trimmedPath === '' ? $base . '/' : $base . '/' . $trimmedPath;
    }
}

if (!function_exists('language_field')) {
    function language_field(): string
    {
        return '<input type="hidden" name="_lang" value="' . e(current_locale()) . '">';
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $configuredUrl = trim((string) config('app.url', ''));

        if ($configuredUrl !== '') {
            $base = rtrim($configuredUrl, '/');
        } else {
            $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
            $base = str_replace('\\', '/', dirname($scriptName));
            $base = ($base === '/' || $base === '.') ? '' : rtrim($base, '/');
        }

        $trimmedPath = ltrim($path, '/');

        if ($trimmedPath === '') {
            return $base !== '' ? $base : '/';
        }

        return ($base !== '' ? $base : '') . '/' . $trimmedPath;
    }
}

if (!function_exists('request_path')) {
    function request_path(): string
    {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $path = (string) parse_url($uri, PHP_URL_PATH);

        $scriptDir = dirname((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($scriptDir !== '/' && $scriptDir !== '.' && str_starts_with($path, $scriptDir)) {
            $path = substr($path, strlen($scriptDir));
        }

        return $path === '' ? '/' : $path;
    }
}

if (!function_exists('is_current_path')) {
    function is_current_path(string $path): bool
    {
        return request_path() === $path;
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = null): mixed
    {
        return Session::get('_old.' . $key, $default);
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Csrf::token();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        $tokenName = (string) config('app.csrf_token_name', '_csrf_token');
        return '<input type="hidden" name="' . e($tokenName) . '" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('flash')) {
    function flash(string $key, mixed $default = null): mixed
    {
        return Session::consumeFlash($key, $default);
    }
}

if (!function_exists('site_setting')) {
    function site_setting(string $key, mixed $default = null): mixed
    {
        static $settings = null;

        if ($settings === null) {
            try {
                $settings = (new SettingService())->all();
            } catch (\Throwable $e) {
                $settings = [];
            }
        }

        return $settings[$key] ?? $default;
    }
}

if (!function_exists('boat_media')) {
    function boat_media(array $boat, int $index = 0): array
    {
        foreach (['cover_image', 'file_path'] as $pathKey) {
            if (!empty($boat[$pathKey])) {
                $path = (string) $boat[$pathKey];

                return [
                    'src' => str_starts_with($path, 'http') ? $path : url(ltrim($path, '/')),
                    'alt' => (string) ($boat['cover_alt'] ?? $boat['alt_text'] ?? $boat['name'] ?? config('front.brand.name', 'MG Family Boats')),
                ];
            }
        }

        if (!empty($boat['images']) && is_array($boat['images'])) {
            foreach ($boat['images'] as $image) {
                if (!empty($image['file_path'])) {
                    $path = (string) $image['file_path'];

                    return [
                        'src' => str_starts_with($path, 'http') ? $path : url(ltrim($path, '/')),
                        'alt' => (string) ($image['alt_text'] ?? $boat['name'] ?? config('front.brand.name', 'MG Family Boats')),
                    ];
                }
            }
        }

        $fallbacks = (array) config('front.boat_fallbacks', []);
        if ($fallbacks !== []) {
            $fallback = $fallbacks[$index % count($fallbacks)];

            return [
                'src' => asset((string) ($fallback['path'] ?? 'images/site/pontoon-beach.jpg')),
                'alt' => (string) ($fallback['alt'] ?? ($boat['name'] ?? config('front.brand.name', 'MG Family Boats'))),
            ];
        }

        return [
            'src' => asset('images/site/pontoon-beach.jpg'),
            'alt' => (string) ($boat['name'] ?? config('front.brand.name', 'MG Family Boats')),
        ];
    }
}

if (!function_exists('localized_boat_field')) {
    function localized_boat_field(array $boat, string $field): string
    {
        $value = (string) ($boat[$field] ?? '');
        $slug = (string) ($boat['slug'] ?? '');

        if ($slug === '' || current_locale() === (string) config('i18n.default', 'fr')) {
            return $value;
        }

        $translated = i18n_value('boats.content.' . $slug . '.' . $field, $value);

        return is_string($translated) ? $translated : $value;
    }
}

if (!function_exists('logger')) {
    function logger(string $level, string $message, array $context = []): void
    {
        $line = sprintf(
            "[%s] %s: %s %s\n",
            date('Y-m-d H:i:s'),
            strtoupper($level),
            $message,
            $context ? json_encode($context, JSON_UNESCAPED_UNICODE) : ''
        );

        $logFile = storage_path('logs/app.log');
        file_put_contents($logFile, $line, FILE_APPEND);
    }
}
