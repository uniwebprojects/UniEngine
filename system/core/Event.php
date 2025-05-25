<?php

namespace Uniengine\system\core;

class Event
{
    protected static EventService $dispatcher;

    public static function init(EventService $dispatcher): void
    {
        self::$dispatcher = $dispatcher;
    }

    public static function listen(string $event, callable $listener): void
    {
        self::$dispatcher->listen($event, $listener);
    }

    public static function dispatch(string $event, ...$payload): void
    {
        self::$dispatcher->dispatch($event, ...$payload);
    }
}
