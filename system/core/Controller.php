<?php

namespace Uniengine\system\core;

use Uniengine\system\core\Registry;

abstract class Controller
{
    protected Registry $registry;

    public function __construct()
    {
        $this->registry = Registry::getInstance();
        $this->data = (object) [];
    }

    public function __get(string $key): mixed
    {
        return $this->registry->$key;
    }

    public function __set(string $key, mixed $value): void
    {
        $this->registry->set($key, $value);
    }
}
