<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');

class Config
{
    private static array $settings = [];

    public static function set(string $key, mixed $value): void
    {
        self::$settings[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::$settings[$key] ?? $default;
    }

    public static function all(): array
    {
        return self::$settings;
    }

    // * бонус
    public static function remove(string $key): void
    {
        unset(self::$settings[$key]);
    }
}

echo "<h2>Задание 3. Config</h2>";

Config::set('app_name', 'Моё приложение');
Config::set('debug', true);
Config::set('db_host', 'localhost');
Config::set('items_per_page', 20);

echo 'app_name: ' . Config::get('app_name') . "<br>\n";
echo 'timezone (нет ключа, по умолчанию): ' . Config::get('timezone', 'Europe/Moscow') . "<br>\n";

echo '<h3>Все настройки</h3><pre>' . htmlspecialchars(print_r(Config::all(), true)) . '</pre>';

Config::remove('debug');
echo '<h3>После remove(\'debug\')</h3><pre>' . htmlspecialchars(print_r(Config::all(), true)) . '</pre>';
