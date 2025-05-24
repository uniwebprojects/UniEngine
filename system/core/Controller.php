<?php

namespace Uniengine\system\core;

abstract class Controller
{
    protected Registry $registry;

    public function __construct(Registry $registry)
    {
        $this->registry = $registry;
        $this->data = new \StdClass;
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
