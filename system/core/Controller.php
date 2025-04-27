<?php

namespace Uniengine\system\core;

abstract class Controller
{
    protected Registry $registry;

    public function __construct(Registry $registry)
    {
        $this->registry = $registry;
    }

    public function __get(string $key)
    {
        return $this->registry->get($key);
    }

    public function __set(string $key, object $value): void
    {
        $this->registry->set($key, $value);
    }
}
