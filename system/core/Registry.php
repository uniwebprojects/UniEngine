<?php

namespace Uniengine\system\core;

class Registry
{
    private static $instance;
    private array $data = [];

    public function __construct()
    {
        self::$instance = $this;
    }

    public static function getInstance(): Registry
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function set(string $key, mixed $value): void
    {
        $this->data[$key] = $value;
    }

    public function get(string $key): mixed
    {
        return $this->data[$key] ?? null;
    }

    public function has(string $key): bool
    {
        return isset($this->data[$key]);
    }
}