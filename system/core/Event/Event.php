<?php

namespace Uniengine\system\core\Event;

class Event
{
    protected static EventService $dispatcher;

    public static function init(EventService $dispatcher): void
    {
        self::$dispatcher = $dispatcher;
    }

    public static function listen(string $event, callable $listener, int $priority = 0): void
    {
        self::$dispatcher->listen($event, $listener, $priority);
    }

    public static function dispatch(string $event, ...$payload): array|string
    {
        return self::$dispatcher->dispatch($event, ...$payload);
    }

    public static function stop(): void
    {
        self::$dispatcher->stopPropagation();
    }
}
