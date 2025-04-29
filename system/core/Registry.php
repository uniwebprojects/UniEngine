<?php

namespace Uniengine\system\core;

use Uniengine\system\core\Traits\Singleton;

class Registry
{
    use Singleton;
    
    private array $data = [];

    public function __construct()
    {
        self::$instance = $this;
    }

    public function set(string $key, mixed $value): void
    {
        $this->data[$key] = $value;
    }

    public function has(string $key): bool
    {
        return isset($this->data[$key]);
    }

    public function __get(string $key)
    {
        return $this->data[$key] ?? null;
    }
}