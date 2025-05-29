<?php

namespace Uniengine\system\core;

class Language
{
    protected static array $data = [];

    public static function load(string $filename): array
    {
        $file = ROOT_DIR . '/app/languages/' . str_replace('.', '/', $filename) . '.php';

        if (is_file($file)) {
            self::$data = array_merge(self::$data, require_once($file));
        }

        return self::$data;
    }

    public static function get(string $key, string $default = ''): string
    {
        return self::$data[$key] ?? $default;
    }

    public function all(): array
    {
        return self::$data;
    }
}
