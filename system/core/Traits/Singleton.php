<?php

namespace Uniengine\system\core\Traits;

trait Singleton
{
    private static $instance;

    public static function getInstance(): static
    {
        if (self::$instance === null) {
            self::$instance = new static();
        }

        return self::$instance;
    }
}